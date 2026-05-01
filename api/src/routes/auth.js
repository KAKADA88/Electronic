const express = require('express');
const router = express.Router();
const { verifyToken } = require('../middleware/auth');
const { registerValidator, loginValidator } = require('../middleware/validator');
const authController = require('../controllers/authController');

router.post('/register', registerValidator, authController.register);
router.post('/login', loginValidator, authController.login);
router.get('/profile', verifyToken, authController.getProfile);
router.put('/profile', verifyToken, authController.updateProfile);
router.put('/change-password', verifyToken, authController.changePassword);

module.exports = router;
