const express = require('express');
const router = express.Router();
const { verifyToken, requireAdmin } = require('../middleware/auth');
const adminController = require('../controllers/adminController');

// All admin routes require authentication and admin role
router.use(verifyToken, requireAdmin);

// Dashboard
router.get('/dashboard/stats', adminController.getDashboardStats);

// Orders
router.get('/orders', adminController.getAllOrders);
router.get('/orders/:id', adminController.getOrderDetails);
router.put('/orders/:id/status', adminController.updateOrderStatus);
router.patch('/orders/:id/payment', adminController.updatePaymentStatus); // Update payment status
router.get('/orders/payment/:status', adminController.getOrdersByPaymentStatus); // Get orders by payment status

// Users
router.get('/users', adminController.getAllUsers);
router.put('/users/:id', adminController.updateUser);

module.exports = router;
