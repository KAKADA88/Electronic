// Middleware files (validator.js, errorHandler.js, upload.js)
// These were already described in IMPLEMENTATION_GUIDE.md
// Creating placeholder - see guide for full implementation

const { body, param, query, validationResult } = require('express-validator');

const validate = (req, res, next) => {
  const errors = validationResult(req);
  if (!errors.isEmpty()) {
    return res.status(400).json({ 
      success: false, 
      errors: errors.array() 
    });
  }
  next();
};

const registerValidator = [
  body('name').trim().notEmpty().withMessage('Name is required'),
  body('email').isEmail().normalizeEmail().withMessage('Valid email is required'),
  body('password').isLength({ min: 6 }).withMessage('Password must be at least 6 characters'),
  validate
];

const loginValidator = [
  body('email').isEmail().normalizeEmail().withMessage('Valid email is required'),
  body('password').notEmpty().withMessage('Password is required'),
  validate
];

const productValidator = [
  body('name').trim().notEmpty().withMessage('Product name is required')
    .isLength({ max: 255 }).withMessage('Product name must be less than 255 characters'),
  body('sku').optional().trim().notEmpty().withMessage('SKU cannot be empty')
    .isLength({ max: 100 }).withMessage('SKU must be less than 100 characters'),
  body('price').isFloat({ min: 0 }).withMessage('Valid price is required (must be >= 0)'),
  body('compare_price').optional().isFloat({ min: 0 }).withMessage('Compare price must be >= 0'),
  body('stock').isInt({ min: 0 }).withMessage('Valid stock quantity is required (must be >= 0)'),
  body('category_id').isInt({ min: 1 }).withMessage('Valid category ID is required'),
  body('description').optional().trim(),
  body('is_featured').optional().isBoolean().withMessage('is_featured must be true or false'),
  validate
];

const cartValidator = [
  body('product_id').isInt({ min: 1 }).withMessage('Valid product ID is required'),
  body('quantity').isInt({ min: 1, max: 999 }).withMessage('Quantity must be between 1 and 999'),
  validate
];

const checkoutValidator = [
  body('shipping_address').trim().notEmpty().withMessage('Shipping address is required'),
  body('payment_method').trim().notEmpty().withMessage('Payment method is required'),
  validate
];

module.exports = {
  validate,
  registerValidator,
  loginValidator,
  productValidator,
  cartValidator,
  checkoutValidator
};
