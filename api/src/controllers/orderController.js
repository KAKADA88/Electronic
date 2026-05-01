const pool = require('../config/database');
const { generateOrderNumber } = require('../utils/helpers');

// @desc    Checkout and create order
// @route   POST /api/orders/checkout
// @access  Private
exports.checkout = async (req, res, next) => {
  const connection = await pool.getConnection();
  
  try {
    await connection.beginTransaction();
    
    const { shipping_address, billing_address, payment_method, notes } = req.body;
    
    // Validate payment method
    const validPaymentMethods = ['khqr', 'aba_khqr', 'cod', 'bank_transfer', 'wing', 'acleda', 'stripe', 'paypal'];
    if (!validPaymentMethods.includes(payment_method)) {
      return res.status(400).json({
        success: false,
        error: 'Invalid payment method. Supported: KHQR, ABA_KHQR, COD, BANK_TRANSFER, WING, ACLEDA, STRIPE, PAYPAL'
      });
    }
    
    // Get cart items
    const [cartItems] = await connection.query(
      `SELECT c.*, p.price, p.stock, p.name, p.sku 
       FROM cart c 
       JOIN products p ON c.product_id = p.id 
       WHERE c.user_id = ?`,
      [req.user.id]
    );
    
    if (cartItems.length === 0) {
      await connection.release();
      return res.status(400).json({
        success: false,
        error: 'Cart is empty'
      });
    }
    
    // Validate stock
    for (const item of cartItems) {
      if (item.stock < item.quantity) {
        await connection.rollback();
        await connection.release();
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
    const order_number = generateOrderNumber();
    
    // Set payment status based on payment method
    let payment_status = 'pending';
    if (payment_method === 'cod') {
      payment_status = 'cod_pending';
    }
    
    // Create order
    const [orderResult] = await connection.query(
      `INSERT INTO orders (order_number, user_id, subtotal, tax, shipping_cost, total_price, 
       payment_method, payment_status, shipping_address, billing_address, notes, status) 
       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
      [order_number, req.user.id, subtotal, tax, shipping_cost, total_price, 
       payment_method, payment_status, shipping_address, billing_address || shipping_address, notes, 'pending']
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
    
    // Get created order with items
    const [orders] = await pool.query('SELECT * FROM orders WHERE id = ?', [order_id]);
    const [items] = await pool.query('SELECT * FROM order_items WHERE order_id = ?', [order_id]);
    
    // Generate QR code URL for KHQR payments
    let qrCodeUrl = null;
    if (['khqr', 'aba_khqr', 'wing', 'acleda'].includes(payment_method)) {
      const baseUrl = `${req.protocol}://${req.get('host')}`;
      // In production, integrate with actual KHQR API
      // For now, use a demo QR code
      qrCodeUrl = `${baseUrl}/uploads/khqr-demo.png`;
    }
    
    const orderData = {
      ...orders[0],
      items,
      qrCodeUrl
    };
    
    res.status(201).json({
      success: true,
      message: 'Order placed successfully',
      data: orderData
    });
  } catch (error) {
    await connection.rollback();
    next(error);
  } finally {
    connection.release();
  }
};

// @desc    Get user orders
// @route   GET /api/orders
// @access  Private
exports.getUserOrders = async (req, res, next) => {
  try {
    const [orders] = await pool.query(
      'SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC',
      [req.user.id]
    );
    
    res.json({
      success: true,
      data: orders
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Get single order
// @route   GET /api/orders/:id
// @access  Private
exports.getOrder = async (req, res, next) => {
  try {
    const [orders] = await pool.query(
      'SELECT * FROM orders WHERE id = ? AND user_id = ?',
      [req.params.id, req.user.id]
    );
    
    if (orders.length === 0) {
      return res.status(404).json({
        success: false,
        error: 'Order not found'
      });
    }
    
    // Get order items
    const [items] = await pool.query(
      'SELECT * FROM order_items WHERE order_id = ?',
      [req.params.id]
    );
    
    res.json({
      success: true,
      data: {
        order: orders[0],
        items
      }
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Confirm payment with receipt (for bank transfer/KHQR)
// @route   POST /api/payments/confirm
// @access  Private
exports.confirmPayment = async (req, res, next) => {
  try {
    const { orderId, receiptImage } = req.body;
    
    // Verify order belongs to user
    const [orders] = await pool.query(
      'SELECT * FROM orders WHERE id = ? AND user_id = ?',
      [orderId, req.user.id]
    );
    
    if (orders.length === 0) {
      return res.status(404).json({
        success: false,
        error: 'Order not found'
      });
    }
    
    const order = orders[0];
    
    // Check if payment is already confirmed
    if (order.payment_status === 'paid') {
      return res.status(400).json({
        success: false,
        error: 'Payment already confirmed'
      });
    }
    
    // Update payment status to waiting_confirmation
    await pool.query(
      `UPDATE orders 
       SET payment_status = 'waiting_confirmation', 
           receipt_image = ?,
           updated_at = NOW()
       WHERE id = ?`,
      [receiptImage || null, orderId]
    );
    
    // Get updated order
    const [updatedOrders] = await pool.query('SELECT * FROM orders WHERE id = ?', [orderId]);
    
    res.json({
      success: true,
      message: 'Payment receipt uploaded successfully. Awaiting admin confirmation.',
      data: updatedOrders[0]
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Get order with QR code (for KHQR payments)
// @route   GET /api/orders/:id/qr
// @access  Private
exports.getOrderQR = async (req, res, next) => {
  try {
    const [orders] = await pool.query(
      'SELECT * FROM orders WHERE id = ? AND user_id = ?',
      [req.params.id, req.user.id]
    );
    
    if (orders.length === 0) {
      return res.status(404).json({
        success: false,
        error: 'Order not found'
      });
    }
    
    const order = orders[0];
    
    // Only generate QR for KHQR-based payments
    if (!['khqr', 'aba_khqr', 'wing', 'acleda'].includes(order.payment_method)) {
      return res.status(400).json({
        success: false,
        error: 'QR code not available for this payment method'
      });
    }
    
    // In production, integrate with actual KHQR API to generate dynamic QR
    const baseUrl = `${req.protocol}://${req.get('host')}`;
    const qrCodeUrl = `${baseUrl}/uploads/khqr-demo.png`;
    
    res.json({
      success: true,
      data: {
        orderId: order.id,
        orderNumber: order.order_number,
        totalAmount: order.total_price,
        paymentMethod: order.payment_method,
        paymentStatus: order.payment_status,
        qrCodeUrl: qrCodeUrl,
        qrPayload: {
          amount: order.total_price,
          currency: 'USD',
          merchantName: 'E-Commerce Store',
          orderId: order.order_number,
          reference: `ORD${String(order.id).padStart(8, '0')}`
        }
      }
    });
  } catch (error) {
    next(error);
  }
};
