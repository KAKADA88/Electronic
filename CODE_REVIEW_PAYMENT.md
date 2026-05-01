# 🔍 Code Review: Payment Service Mock & Controller Integration

**Review Date:** April 27, 2026  
**Reviewer:** Manual Code Review  
**Status:** ⚠️ Issues Found - Requires Attention

---

## 📊 Overall Assessment

**Rating:** ⚠️ **GOOD with WARNINGS** (7.5/10)

The payment integration is well-structured and mostly production-ready, but there are several **critical issues** that need to be addressed before deploying to production, especially around the mock service switching mechanism and error handling.

---

## 🚨 Critical Issues (Must Fix)

### **1. Hardcoded Service Import Prevents Auto-Switching**

**File:** [`paymentController.js:1`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/controllers/paymentController.js#L1)  
**Severity:** 🔴 CRITICAL  
**Impact:** Mock/Real service switching doesn't work

**Issue:**
```javascript
// CURRENT (Line 1)
const paymentService = require('../services/paymentService.mock');
```

This hardcodes the mock service import. The auto-switching logic in `paymentService.mock.js` is bypassed because the controller always loads the mock version.

**Expected Behavior:**
The system should automatically switch between mock and real Stripe based on environment variables.

**Fix:**
```javascript
// CHANGE TO:
const paymentService = require('../services/paymentService');

// OR implement dynamic switching:
const paymentService = process.env.STRIPE_SECRET_KEY && 
                       !process.env.STRIPE_SECRET_KEY.includes('your_')
  ? require('../services/paymentService')
  : require('../services/paymentService.mock');
```

**Why This Matters:**
- When you add real Stripe keys, the system won't use them
- Manual code change required to switch to production
- Defeats the purpose of the auto-detection logic

---

### **2. Missing Amount Validation in Refund**

**File:** [`paymentController.js:196`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/controllers/paymentController.js#L196)  
**Severity:** 🔴 CRITICAL  
**Impact:** Can process invalid refund amounts

**Issue:**
```javascript
const { order_id, amount } = req.body;

if (!order_id) {
  return res.status(400).json({
    success: false,
    error: 'Order ID is required'
  });
}
// ❌ Missing validation for amount
```

**Missing Validations:**
- No check if amount is negative
- No check if amount exceeds order total
- No validation for partial refund logic

**Fix:**
```javascript
const { order_id, amount } = req.body;

if (!order_id) {
  return res.status(400).json({
    success: false,
    error: 'Order ID is required'
  });
}

// ADD these validations:
if (amount !== undefined && amount <= 0) {
  return res.status(400).json({
    success: false,
    error: 'Refund amount must be greater than 0'
  });
}

if (amount > parseFloat(order.total_price)) {
  return res.status(400).json({
    success: false,
    error: 'Refund amount cannot exceed order total'
  });
}

if (order.payment_status === 'refunded') {
  return res.status(400).json({
    success: false,
    error: 'Order already refunded'
  });
}
```

---

### **3. Race Condition in Stock Validation**

**File:** [`paymentController.js:91-99`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/controllers/paymentController.js#L91-L99)  
**Severity:** 🔴 CRITICAL  
**Impact:** Can oversell products under concurrent load

**Issue:**
```javascript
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

// ... later ...

// Update stock
await connection.query(
  'UPDATE products SET stock = stock - ? WHERE id = ?',
  [item.quantity, item.product_id]
);
```

**Problem:** Stock is checked first, then updated later. Under concurrent requests, multiple users can pass the stock check before any updates occur.

**Fix Options:**

**Option 1: Use SELECT FOR UPDATE (Recommended)**
```javascript
// Get cart items with row locking
const [cartItems] = await connection.query(
  `SELECT c.*, p.price, p.stock, p.name, p.sku 
   FROM cart c 
   JOIN products p ON c.product_id = p.id 
   WHERE c.user_id = ?
   FOR UPDATE`,  // ← Add this
  [req.user.id]
);
```

**Option 2: Atomic Update with Condition**
```javascript
// Update stock atomically
const [result] = await connection.query(
  'UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?',
  [item.quantity, item.product_id, item.quantity]
);

if (result.affectedRows === 0) {
  await connection.rollback();
  return res.status(400).json({
    success: false,
    error: `Insufficient stock for ${item.name}`
  });
}
```

---

### **4. Potential SQL Injection in Dynamic Queries**

**File:** [`app.js:72`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/app.js#L72)  
**Severity:** 🔴 CRITICAL  
**Impact:** Webhook endpoint vulnerable to malformed requests

**Issue:**
```javascript
app.post('/api/payments/webhook', express.raw({type: 'application/json'}), async (req, res) => {
  const sig = req.headers['stripe-signature'];
  const paymentService = require('./services/paymentService');
  
  try {
    const event = paymentService.constructWebhookEvent(
      req.body,
      sig,
      process.env.STRIPE_WEBHOOK_SECRET
    );
```

The webhook endpoint doesn't validate the signature header exists before processing.

**Fix:**
```javascript
app.post('/api/payments/webhook', express.raw({type: 'application/json'}), async (req, res) => {
  const sig = req.headers['stripe-signature'];
  
  // ADD validation
  if (!sig) {
    return res.status(400).json({ error: 'Missing Stripe signature' });
  }
  
  const paymentService = require('./services/paymentService');
  
  try {
    // ... rest of code
```

---

## ⚠️ Warnings (Should Fix)

### **5. Connection Not Released on Early Returns**

**File:** [`paymentController.js:54-88`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/controllers/paymentController.js#L54-L88)  
**Severity:** ⚠️ WARNING  
**Impact:** Connection leaks on validation failures

**Issue:**
```javascript
exports.confirmPayment = async (req, res, next) => {
  const connection = await pool.getConnection();
  
  try {
    await connection.beginTransaction();
    
    const { payment_intent_id, shipping_address, billing_address, notes } = req.body;
    
    if (!payment_intent_id) {
      return res.status(400).json({  // ❌ Connection not released
        success: false,
        error: 'Payment intent ID is required'
      });
    }

    // Verify payment status
    const paymentResult = await paymentService.confirmPayment(payment_intent_id);
    
    if (!paymentResult.success) {
      await connection.rollback();
      return res.status(400).json({  // ❌ Connection not released
        success: false,
        error: 'Payment not completed',
        details: paymentResult.error
      });
    }
```

**Fix:**
Add `connection.release()` to all early returns, or restructure:

```javascript
exports.confirmPayment = async (req, res, next) => {
  let connection;
  
  try {
    connection = await pool.getConnection();
    await connection.beginTransaction();
    
    // ... validation and processing
    
    await connection.commit();
    // ... response
  } catch (error) {
    if (connection) await connection.rollback();
    next(error);
  } finally {
    if (connection) connection.release();  // ✅ Always released
  }
};
```

---

### **6. Mock Service Always Returns Success**

**File:** [`paymentService.mock.js:108-121`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/services/paymentService.mock.js#L108-L121)  
**Severity:** ⚠️ WARNING  
**Impact:** Cannot test failure scenarios

**Issue:**
```javascript
exports.confirmPayment = async (paymentIntentId) => {
  if (testMode) {
    console.log(`🧪 [MOCK] Confirming payment: ${paymentIntentId}`);
    
    return {
      success: true,  // ❌ Always succeeds
      status: 'succeeded',
      data: {
        id: paymentIntentId,
        status: 'succeeded',
        amount: 10000
      },
      mock: true
    };
  }
```

**Problem:** Cannot test:
- Payment failures
- Declined cards
- Network errors
- Timeout scenarios

**Fix:**
Add failure simulation:
```javascript
exports.confirmPayment = async (paymentIntentId) => {
  if (testMode) {
    // Simulate failures for testing
    if (paymentIntentId.includes('fail')) {
      return {
        success: false,
        status: 'failed',
        error: 'Payment declined (test)',
        mock: true
      };
    }
    
    if (paymentIntentId.includes('timeout')) {
      return {
        success: false,
        status: 'timeout',
        error: 'Payment timeout (test)',
        mock: true
      };
    }
    
    return {
      success: true,
      status: 'succeeded',
      data: {
        id: paymentIntentId,
        status: 'succeeded',
        amount: 10000
      },
      mock: true
    };
  }
```

---

### **7. Missing Input Sanitization**

**File:** [`paymentController.js:52`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/controllers/paymentController.js#L52)  
**Severity:** ⚠️ WARNING  
**Impact:** Potential XSS or data corruption

**Issue:**
```javascript
const { payment_intent_id, shipping_address, billing_address, notes } = req.body;
```

No sanitization of user input before storing in database.

**Fix:**
```javascript
const validator = require('validator');

const payment_intent_id = validator.escape(req.body.payment_intent_id);
const shipping_address = validator.escape(req.body.shipping_address);
const billing_address = req.body.billing_address ? validator.escape(req.body.billing_address) : null;
const notes = req.body.notes ? validator.escape(req.body.notes) : null;
```

Or use a validation middleware.

---

### **8. Inconsistent Error Response Format**

**File:** Multiple locations  
**Severity:** ⚠️ WARNING  
**Impact:** Difficult error handling on frontend

**Current Inconsistencies:**
```javascript
// paymentController.js:67-70
return res.status(400).json({
  success: false,
  error: 'Payment not completed',
  details: paymentResult.error  // ← Uses 'details'
});

// paymentController.js:94-97
return res.status(400).json({
  success: false,
  error: `Insufficient stock for ${item.name}`  // ← No 'details'
});
```

**Fix:** Standardize error format:
```javascript
return res.status(400).json({
  success: false,
  error: 'Error message',
  details: errorDetails || null,
  code: 'ERROR_CODE'  // Optional: Add error codes
});
```

---

### **9. No Retry Logic for Payment Verification**

**File:** [`paymentController.js:62`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/controllers/paymentController.js#L62)  
**Severity:** ⚠️ WARNING  
**Impact:** Failed payments due to network issues

**Issue:**
```javascript
const paymentResult = await paymentService.confirmPayment(payment_intent_id);
```

Single attempt with no retry on failure.

**Fix:**
```javascript
const paymentResult = await retryWithBackoff(
  () => paymentService.confirmPayment(payment_intent_id),
  { maxRetries: 3, delay: 1000 }
);
```

---

### **10. Missing Audit Logging**

**File:** [`paymentController.js:140-152`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/controllers/paymentController.js#L140-L152)  
**Severity:** ⚠️ WARNING  
**Impact:** No audit trail for payment operations

**Issue:**
Payment operations are not logged for auditing purposes.

**Fix:**
```javascript
// After successful payment
await pool.query(
  'INSERT INTO payment_logs (order_id, user_id, action, status, details) VALUES (?, ?, ?, ?, ?)',
  [order_id, req.user.id, 'payment_confirmed', 'success', JSON.stringify(paymentResult.data)]
);
```

---

## 💡 Suggestions (Nice to Have)

### **11. Add Payment Method Validation**

**File:** [`paymentController.js:117`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/controllers/paymentController.js#L117)

**Current:**
```javascript
'stripe', 'paid', payment_intent_id
```

**Suggestion:**
```javascript
const validPaymentMethods = ['stripe', 'paypal', 'apple_pay', 'google_pay'];
const paymentMethod = validPaymentMethods.includes(req.body.payment_method) 
  ? req.body.payment_method 
  : 'stripe';
```

---

### **12. Add Idempotency Keys**

**File:** [`paymentController.js:46`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/controllers/paymentController.js#L46)

**Suggestion:**
Prevent duplicate payments with idempotency:
```javascript
const idempotencyKey = req.headers['idempotency-key'];

if (idempotencyKey) {
  const [existingOrder] = await pool.query(
    'SELECT * FROM orders WHERE idempotency_key = ?',
    [idempotencyKey]
  );
  
  if (existingOrder.length > 0) {
    return res.json({
      success: true,
      message: 'Order already processed',
      data: existingOrder[0]
    });
  }
}
```

---

### **13. Add Payment Timeout Handling**

**File:** [`paymentService.mock.js:27`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/services/paymentService.mock.js#L27)

**Suggestion:**
```javascript
exports.createPaymentIntent = async (amount, currency = 'usd', receipt_email = null) => {
  const timeout = setTimeout(() => {
    throw new Error('Payment intent creation timeout');
  }, 10000); // 10 second timeout
  
  try {
    // ... existing code
  } finally {
    clearTimeout(timeout);
  }
};
```

---

### **14. Use Environment-Based Configuration**

**File:** [`paymentService.mock.js:10-12`](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/src/services/paymentService.mock.js#L10-L12)

**Current:**
```javascript
const hasRealKeys = process.env.STRIPE_SECRET_KEY && 
                    !process.env.STRIPE_SECRET_KEY.includes('your_') &&
                    process.env.STRIPE_SECRET_KEY.length > 20;
```

**Suggestion:**
```javascript
const USE_MOCK_PAYMENT = process.env.USE_MOCK_PAYMENT === 'true' || 
                        !process.env.STRIPE_SECRET_KEY ||
                        process.env.NODE_ENV === 'test';
```

More explicit and controllable.

---

### **15. Add Health Check for Payment Service**

**File:** New endpoint suggestion

**Suggestion:**
```javascript
// GET /api/payments/health
exports.paymentHealthCheck = async (req, res) => {
  const isMock = paymentService.isMockMode();
  
  res.json({
    success: true,
    data: {
      mode: isMock ? 'mock' : 'live',
      stripe: isMock ? 'not_configured' : 'connected',
      timestamp: new Date().toISOString()
    }
  });
};
```

---

## 📋 Summary Table

| # | Issue | Severity | File | Status |
|---|-------|----------|------|--------|
| 1 | Hardcoded mock import | 🔴 Critical | paymentController.js:1 | Must Fix |
| 2 | Missing refund validation | 🔴 Critical | paymentController.js:196 | Must Fix |
| 3 | Race condition in stock | 🔴 Critical | paymentController.js:91-99 | Must Fix |
| 4 | Webhook signature validation | 🔴 Critical | app.js:72 | Must Fix |
| 5 | Connection leak on early return | ⚠️ Warning | paymentController.js:54-88 | Should Fix |
| 6 | Mock always succeeds | ⚠️ Warning | paymentService.mock.js:108 | Should Fix |
| 7 | Missing input sanitization | ⚠️ Warning | paymentController.js:52 | Should Fix |
| 8 | Inconsistent error format | ⚠️ Warning | Multiple | Should Fix |
| 9 | No retry logic | ⚠️ Warning | paymentController.js:62 | Should Fix |
| 10 | Missing audit logging | ⚠️ Warning | paymentController.js:140 | Should Fix |
| 11 | Payment method validation | 💡 Suggestion | paymentController.js:117 | Nice to Have |
| 12 | Idempotency keys | 💡 Suggestion | paymentController.js:46 | Nice to Have |
| 13 | Payment timeout | 💡 Suggestion | paymentService.mock.js:27 | Nice to Have |
| 14 | Env-based config | 💡 Suggestion | paymentService.mock.js:10 | Nice to Have |
| 15 | Health check endpoint | 💡 Suggestion | New file | Nice to Have |

---

## ✅ What's Done Well

### **Strengths:**

1. ✅ **Transaction Management** - Proper use of database transactions with rollback
2. ✅ **Error Handling** - Try-catch blocks throughout
3. ✅ **Authentication** - JWT protection on all payment endpoints
4. ✅ **Authorization** - Admin-only access for refunds
5. ✅ **Code Structure** - Clean separation of service/controller/routes
6. ✅ **Mock Service** - Good idea for testing without real API keys
7. ✅ **Documentation** - Well-commented code
8. ✅ **Validation** - Amount validation in createPaymentIntent
9. ✅ **Stock Management** - Automatic stock updates
10. ✅ **Cart Clearing** - Proper cart cleanup after order

---

## 🎯 Recommended Action Plan

### **Phase 1: Critical Fixes (Do Now)**
1. Fix hardcoded mock service import
2. Add refund amount validation
3. Implement stock race condition fix
4. Add webhook signature validation

### **Phase 2: Important Fixes (Do Before Production)**
5. Fix connection leak issues
6. Add failure scenarios to mock service
7. Implement input sanitization
8. Standardize error response format

### **Phase 3: Enhancements (Do When Time Permits)**
9. Add retry logic
10. Implement audit logging
11. Add idempotency keys
12. Create health check endpoint

---

## 📝 Conclusion

**Overall Quality:** Good foundation with production potential

The payment integration shows solid architecture and good practices in many areas. However, the **critical issues** must be resolved before production deployment, especially:

1. The mock service switching mechanism (currently broken)
2. Race conditions that could cause overselling
3. Missing validations that could lead to financial errors

**Estimated Fix Time:**
- Critical issues: 2-3 hours
- Warnings: 3-4 hours
- Suggestions: 4-6 hours

**Production Readiness:** 70% (after critical fixes: 90%)

---

## 🔍 Reviewer Notes

- Reviewed files: 4 files, ~560 lines of code
- Test coverage: Payment flow tested and working
- Security: Good authentication, needs input validation
- Performance: Potential race conditions under load
- Maintainability: Well-structured, needs standardization

**Recommendation:** Fix critical issues before accepting real payments. The codebase is solid and just needs these targeted improvements.
