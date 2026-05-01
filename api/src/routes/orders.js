const express = require('express');
const router = express.Router();
const { verifyToken } = require('../middleware/auth');
const { checkoutValidator } = require('../middleware/validator');
const orderController = require('../controllers/orderController');

// Checkout and create order
router.post('/checkout', verifyToken, checkoutValidator, orderController.checkout);

// Get user orders
router.get('/', verifyToken, orderController.getUserOrders);

// Get single order
router.get('/:id', verifyToken, orderController.getOrder);

// Get order QR code (for KHQR payments)
router.get('/:id/qr', verifyToken, orderController.getOrderQR);

module.exports = router;
