// Dynamic service import - auto-switches between mock and real Stripe
const hasRealKeys = process.env.STRIPE_SECRET_KEY && 
                    !process.env.STRIPE_SECRET_KEY.includes('your_') &&
                    process.env.STRIPE_SECRET_KEY.length > 20;

const paymentService = hasRealKeys 
  ? require('../services/paymentService') 
  : require('../services/paymentService.mock');
const pool = require('../config/database');

// @desc    Create payment intent for checkout
// @route   POST /api/payments/create-intent
// @access  Private
exports.createPaymentIntent = async (req, res, next) => {
  try {
    const { amount, currency = 'usd' } = req.body;
    
    if (!amount || amount <= 0) {
      return res.status(400).json({
        success: false,
        error: 'Valid amount is required'
      });
    }

    const result = await paymentService.createPaymentIntent(
      amount,
      currency,
      req.user.email
    );

    if (!result.success) {
      return res.status(500).json({
        success: false,
        error: result.error
      });
    }

    res.json({
      success: true,
      data: {
        clientSecret: result.clientSecret,
        paymentIntentId: result.paymentIntentId,
        mock: result.mock || false
      }
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Confirm payment and complete order
// @route   POST /api/payments/confirm
// @access  Private
exports.confirmPayment = async (req, res, next) => {
  let connection;
  
  try {
    connection = await pool.getConnection();
    await connection.beginTransaction();
    
    const { payment_intent_id, shipping_address, billing_address, notes } = req.body;
    
    if (!payment_intent_id) {
      await connection.rollback();
      connection.release();
      return res.status(400).json({
        success: false,
        error: 'Payment intent ID is required'
      });
    }

    // Verify payment status
    const paymentResult = await paymentService.confirmPayment(payment_intent_id);
    
    if (!paymentResult.success) {
      await connection.rollback();
      connection.release();
      return res.status(400).json({
        success: false,
        error: 'Payment not completed',
        details: paymentResult.error
      });
    }

    // Get cart items with row-level locking to prevent race conditions
    const [cartItems] = await connection.query(
      `SELECT c.*, p.price, p.stock, p.name, p.sku 
       FROM cart c 
       JOIN products p ON c.product_id = p.id 
       WHERE c.user_id = ?
       FOR UPDATE`,
      [req.user.id]
    );
    
    if (cartItems.length === 0) {
      await connection.rollback();
      return res.status(400).json({
        success: false,
        error: 'Cart is empty'
      });
    }

    // Validate stock
    for (const item of cartItems) {
      if (item.stock < item.quantity) {
        await connection.rollback();
        return res.status(400).json({
          success: false,
          error: `Insufficient stock for ${item.name}`
        });
      }
    }

    // Calculate totals
    const subtotal = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const tax = subtotal * 0.1; // 10% tax
    const shipping_cost = subtotal > 500 ? 0 : 50; // Free shipping over $500
    const total_price = subtotal + tax + shipping_cost;

    // Generate order number
    const { generateOrderNumber } = require('../utils/helpers');
    const order_number = generateOrderNumber();

    // Create order with payment info
    const [orderResult] = await connection.query(
      `INSERT INTO orders (order_number, user_id, subtotal, tax, shipping_cost, total_price, 
       payment_method, payment_status, payment_intent_id, shipping_address, billing_address, notes, status) 
       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
      [order_number, req.user.id, subtotal, tax, shipping_cost, total_price, 
       'stripe', 'paid', payment_intent_id, shipping_address, billing_address, notes, 'confirmed']
    );

    const order_id = orderResult.insertId;

    // Create order items and update stock
    for (const item of cartItems) {
      await connection.query(
        `INSERT INTO order_items (order_id, product_id, product_name, product_sku, quantity, price, total) 
         VALUES (?, ?, ?, ?, ?, ?, ?)`,
        [order_id, item.product_id, item.name, item.sku, item.quantity, item.price, item.price * item.quantity]
      );
      
      // Update stock
      await connection.query(
        'UPDATE products SET stock = stock - ? WHERE id = ?',
        [item.quantity, item.product_id]
      );
    }

    // Clear cart
    await connection.query('DELETE FROM cart WHERE user_id = ?', [req.user.id]);

    await connection.commit();

    // Get created order
    const [orders] = await pool.query('SELECT * FROM orders WHERE id = ?', [order_id]);

    res.status(201).json({
      success: true,
      message: 'Payment confirmed and order created successfully',
      data: {
        order: orders[0],
        payment: paymentResult.data
      }
    });
  } catch (error) {
    if (connection) {
      await connection.rollback();
      connection.release();
    }
    next(error);
  }
};

// @desc    Get payment status
// @route   GET /api/payments/status/:paymentIntentId
// @access  Private
exports.getPaymentStatus = async (req, res, next) => {
  try {
    const { paymentIntentId } = req.params;
    
    const result = await paymentService.retrievePaymentIntent(paymentIntentId);
    
    if (!result.success) {
      return res.status(400).json({
        success: false,
        error: result.error
      });
    }

    res.json({
      success: true,
      data: {
        status: result.data.status,
        amount: result.data.amount,
        currency: result.data.currency,
        created: result.data.created
      }
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Process refund
// @route   POST /api/payments/refund
// @access  Admin
exports.processRefund = async (req, res, next) => {
  try {
    const { order_id, amount } = req.body;
    
    if (!order_id) {
      return res.status(400).json({
        success: false,
        error: 'Order ID is required'
      });
    }

    // Get order payment info
    const [orders] = await pool.query(
      'SELECT * FROM orders WHERE id = ? AND payment_intent_id IS NOT NULL',
      [order_id]
    );

    if (orders.length === 0) {
      return res.status(404).json({
        success: false,
        error: 'Order not found or no payment info'
      });
    }

    const order = orders[0];

    // Validate refund amount
    if (amount !== undefined && amount <= 0) {
      return res.status(400).json({
        success: false,
        error: 'Refund amount must be greater than 0'
      });
    }

    if (amount !== undefined && amount > parseFloat(order.total_price)) {
      return res.status(400).json({
        success: false,
        error: 'Refund amount cannot exceed order total'
      });
    }

    if (order.payment_status === 'refunded') {
      return res.status(400).json({
        success: false,
        error: 'Order has already been refunded'
      });
    }

    if (order.payment_status !== 'paid') {
      return res.status(400).json({
        success: false,
        error: 'Can only refund paid orders'
      });
    }

    // Process refund
    const refundResult = await paymentService.createRefund(
      order.payment_intent_id,
      amount
    );

    if (!refundResult.success) {
      return res.status(400).json({
        success: false,
        error: refundResult.error
      });
    }

    // Update order status
    await pool.query(
      'UPDATE orders SET payment_status = ?, status = ? WHERE id = ?',
      ['refunded', 'cancelled', order_id]
    );

    res.json({
      success: true,
      message: 'Refund processed successfully',
      data: refundResult.data
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Get supported payment methods
// @route   GET /api/payments/methods
// @access  Public
exports.getPaymentMethods = async (req, res, next) => {
  try {
    const methods = paymentService.getSupportedPaymentMethods();
    
    res.json({
      success: true,
      data: methods
    });
  } catch (error) {
    next(error);
  }
};

module.exports = exports;
