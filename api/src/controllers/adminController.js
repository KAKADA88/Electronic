const pool = require('../config/database');

// @desc    Get dashboard statistics
// @route   GET /api/admin/dashboard/stats
// @access  Private/Admin
exports.getDashboardStats = async (req, res, next) => {
  try {
    // Total revenue
    const [revenueResult] = await pool.query(
      "SELECT COALESCE(SUM(total_price), 0) as total_revenue FROM orders WHERE payment_status = 'paid'"
    );
    
    // Total orders
    const [ordersResult] = await pool.query("SELECT COUNT(*) as total_orders FROM orders");
    
    // Total users
    const [usersResult] = await pool.query("SELECT COUNT(*) as total_users FROM users WHERE role = 'customer'");
    
    // Total products
    const [productsResult] = await pool.query("SELECT COUNT(*) as total_products FROM products");
    
    // Low stock products
    const [lowStock] = await pool.query(
      "SELECT id, name, stock, price FROM products WHERE stock < 10 AND is_active = 1 ORDER BY stock ASC LIMIT 10"
    );
    
    // Recent orders
    const [recentOrders] = await pool.query(
      `SELECT o.id, o.order_number, o.total_price, o.status, o.created_at, u.name as customer_name 
       FROM orders o 
       JOIN users u ON o.user_id = u.id 
       ORDER BY o.created_at DESC 
       LIMIT 10`
    );
    
    // Monthly revenue (last 6 months)
    const [monthlyRevenue] = await pool.query(`
      SELECT 
        DATE_FORMAT(created_at, '%Y-%m') as month,
        COUNT(*) as orders,
        SUM(total_price) as revenue
      FROM orders 
      WHERE payment_status = 'paid' 
      AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
      GROUP BY DATE_FORMAT(created_at, '%Y-%m')
      ORDER BY month ASC
    `);
    
    res.json({
      success: true,
      data: {
        totalRevenue: parseFloat(revenueResult[0].total_revenue),
        totalOrders: ordersResult[0].total_orders,
        totalUsers: usersResult[0].total_users,
        totalProducts: productsResult[0].total_products,
        lowStockProducts: lowStock,
        recentOrders,
        monthlyRevenue
      }
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Get all orders
// @route   GET /api/admin/orders
// @access  Private/Admin
exports.getAllOrders = async (req, res, next) => {
  try {
    const { status, page, limit } = req.query;
    const pageNum = parseInt(page) || 1;
    const limitNum = parseInt(limit) || 20;
    const offset = (pageNum - 1) * limitNum;
    
    let sql = `SELECT o.*, u.name as customer_name, u.email as customer_email 
               FROM orders o 
               JOIN users u ON o.user_id = u.id`;
    let countSql = 'SELECT COUNT(*) as total FROM orders o';
    const params = [];
    
    if (status) {
      sql += ' WHERE o.status = ?';
      countSql += ' WHERE o.status = ?';
      params.push(status);
    }
    
    sql += ' ORDER BY o.created_at DESC LIMIT ? OFFSET ?';
    params.push(limitNum, offset);
    
    const [orders] = await pool.query(sql, params);
    const [countResult] = await pool.query(countSql, status ? [status] : []);
    
    res.json({
      success: true,
      data: {
        orders,
        pagination: {
          current_page: pageNum,
          per_page: limitNum,
          total_items: countResult[0].total,
          total_pages: Math.ceil(countResult[0].total / limitNum)
        }
      }
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Update order status
// @route   PUT /api/admin/orders/:id/status
// @access  Private/Admin
exports.updateOrderStatus = async (req, res, next) => {
  try {
    const { status, payment_status, tracking_number } = req.body;
    
    const [result] = await pool.query(
      'UPDATE orders SET status = ?, payment_status = COALESCE(?, payment_status), tracking_number = COALESCE(?, tracking_number) WHERE id = ?',
      [status, payment_status, tracking_number, req.params.id]
    );
    
    if (result.affectedRows === 0) {
      return res.status(404).json({
        success: false,
        error: 'Order not found'
      });
    }
    
    res.json({
      success: true,
      message: 'Order updated successfully'
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Get order details
// @route   GET /api/admin/orders/:id
// @access  Private/Admin
exports.getOrderDetails = async (req, res, next) => {
  try {
    const [orders] = await pool.query(
      `SELECT o.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone 
       FROM orders o 
       JOIN users u ON o.user_id = u.id 
       WHERE o.id = ?`,
      [req.params.id]
    );
    
    if (orders.length === 0) {
      return res.status(404).json({
        success: false,
        error: 'Order not found'
      });
    }
    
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

// @desc    Get all users
// @route   GET /api/admin/users
// @access  Private/Admin
exports.getAllUsers = async (req, res, next) => {
  try {
    const [users] = await pool.query(
      'SELECT id, name, email, role, phone, address, is_active, created_at FROM users ORDER BY created_at DESC'
    );
    
    res.json({
      success: true,
      data: users
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Update user
// @route   PUT /api/admin/users/:id
// @access  Private/Admin
exports.updateUser = async (req, res, next) => {
  try {
    const { role, is_active } = req.body;
    
    await pool.query(
      'UPDATE users SET role = COALESCE(?, role), is_active = COALESCE(?, is_active) WHERE id = ?',
      [role, is_active, req.params.id]
    );
    
    res.json({
      success: true,
      message: 'User updated successfully'
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Update order payment status
// @route   PATCH /api/admin/orders/:id/payment
// @access  Private/Admin
exports.updatePaymentStatus = async (req, res, next) => {
  try {
    const { paymentStatus, payment_method, transaction_id } = req.body;
    
    // Validate payment status
    const validPaymentStatuses = [
      'pending',
      'waiting_confirmation',
      'paid',
      'failed',
      'cod_pending',
      'refunded'
    ];
    
    if (!validPaymentStatuses.includes(paymentStatus)) {
      return res.status(400).json({
        success: false,
        error: `Invalid payment status. Valid values: ${validPaymentStatuses.join(', ')}`
      });
    }
    
    // Get current order
    const [orders] = await pool.query(
      'SELECT * FROM orders WHERE id = ?',
      [req.params.id]
    );
    
    if (orders.length === 0) {
      return res.status(404).json({
        success: false,
        error: 'Order not found'
      });
    }
    
    const order = orders[0];
    
    // If marking as paid, update order status to processing
    let orderStatus = order.status;
    if (paymentStatus === 'paid') {
      orderStatus = 'processing';
    }
    
    // Update payment status
    await pool.query(
      `UPDATE orders 
       SET payment_status = ?, 
           payment_method = COALESCE(?, payment_method),
           transaction_id = COALESCE(?, transaction_id),
           status = ?,
           updated_at = NOW()
       WHERE id = ?`,
      [paymentStatus, payment_method, transaction_id, orderStatus, req.params.id]
    );
    
    // Get updated order
    const [updatedOrders] = await pool.query(
      `SELECT o.*, u.name as customer_name, u.email as customer_email 
       FROM orders o 
       JOIN users u ON o.user_id = u.id 
       WHERE o.id = ?`,
      [req.params.id]
    );
    
    res.json({
      success: true,
      message: `Payment status updated to ${paymentStatus}`,
      data: updatedOrders[0]
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Get orders by payment status
// @route   GET /api/admin/orders/payment/:status
// @access  Private/Admin
exports.getOrdersByPaymentStatus = async (req, res, next) => {
  try {
    const { status } = req.params;
    
    const [orders] = await pool.query(
      `SELECT o.*, u.name as customer_name, u.email as customer_email 
       FROM orders o 
       JOIN users u ON o.user_id = u.id 
       WHERE o.payment_status = ?
       ORDER BY o.created_at DESC`,
      [status]
    );
    
    res.json({
      success: true,
      count: orders.length,
      data: orders
    });
  } catch (error) {
    next(error);
  }
};
