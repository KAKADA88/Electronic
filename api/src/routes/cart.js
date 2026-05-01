const express = require('express');
const router = express.Router();
const { verifyToken } = require('../middleware/auth');
const { cartValidator } = require('../middleware/validator');
const cartController = require('../controllers/cartController');

router.get('/', verifyToken, cartController.getCart);
router.post('/', verifyToken, cartValidator, cartController.addToCart);
router.put('/:id', verifyToken, cartController.updateCartItem);
router.delete('/:id', verifyToken, cartController.removeFromCart);
router.delete('/', verifyToken, cartController.clearCart);

module.exports = router;
