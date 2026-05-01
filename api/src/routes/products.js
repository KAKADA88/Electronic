const express = require('express');
const router = express.Router();
const { verifyToken, requireAdmin, optionalAuth } = require('../middleware/auth');
const { productValidator } = require('../middleware/validator');
const upload = require('../middleware/upload');
const productController = require('../controllers/productController');

// Public routes
router.get('/', productController.getProducts);
router.get('/featured', productController.getFeaturedProducts);
router.get('/:id', productController.getProduct);

// Admin routes
router.post('/', verifyToken, requireAdmin, upload.single('image'), productValidator, productController.createProduct);
router.put('/:id', verifyToken, requireAdmin, upload.single('image'), productController.updateProduct);
router.delete('/:id', verifyToken, requireAdmin, productController.deleteProduct);
router.get('/stats', verifyToken, requireAdmin, productController.getProductStats);

module.exports = router;
