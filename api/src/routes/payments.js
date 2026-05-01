const express = require('express');
const router = express.Router();
const { verifyToken: protect, requireAdmin: admin } = require('../middleware/auth');
const paymentController = require('../controllers/paymentController');
const orderController = require('../controllers/orderController');

// Public routes
router.get('/methods', paymentController.getPaymentMethods);

// Protected routes (require authentication)
router.post('/create-intent', protect, paymentController.createPaymentIntent);
router.post('/confirm', protect, paymentController.confirmPayment);
router.post('/order-confirm', protect, orderController.confirmPayment); // Confirm payment with receipt
router.get('/status/:paymentIntentId', protect, paymentController.getPaymentStatus);

// Admin routes
router.post('/refund', protect, admin, paymentController.processRefund);

module.exports = router;
