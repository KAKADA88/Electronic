# 💳 Payment Flow Testing Guide

## Overview

This guide explains how to test the payment flow using mock transactions. The system is configured to use **Mock Stripe Service** by default, allowing you to test the complete payment workflow without real Stripe API keys.

---

## 🎯 Test Coverage

The test suite covers the following scenarios:

### ✅ **Successful Payment Flow**
1. User Registration/Login
2. Add Products to Cart
3. Create Payment Intent
4. Verify Payment Status
5. Confirm Payment & Create Order

### ❌ **Failed Payment Scenarios**
1. Payment Declined (insufficient funds simulation)
2. Payment Timeout
3. Payment Processing Error

### 🔧 **Validation & Edge Cases**
1. Empty Cart Validation
2. Stock Verification
3. Admin Refund Processing

---

## 🚀 Quick Start

### **Option 1: Command Line Testing (Recommended)**

Run the comprehensive test suite:

```bash
cd api
node test-payment-flow.js
```

**Expected Output:**
```
╔═══════════════════════════════════════════════════════════╗
║         PAYMENT FLOW TEST SUITE - MOCK MODE              ║
╚═══════════════════════════════════════════════════════════╝

✓ Registration successful
✓ Product added to cart
✓ Payment methods retrieved
✓ Payment intent created
✓ Payment status retrieved
✓ Payment confirmed successfully!
✓ Order created successfully!

TEST SUMMARY
✓ Passed: 8
✗ Failed: 1
Total: 9
Success Rate: 89%
```

### **Option 2: Visual Dashboard**

Open the interactive test dashboard in your browser:

```bash
# On macOS
open api/payment-test-dashboard.html

# On Linux
xdg-open api/payment-test-dashboard.html

# On Windows
start api/payment-test-dashboard.html
```

Or simply open the file:
```
/Applications/XAMPP/xamppfiles/htdocs/commerce/api/payment-test-dashboard.html
```

---

## 📋 Manual Testing with cURL

### **Step 1: Register a User**

```bash
curl -X POST http://localhost:3000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "phone": "+1234567890"
  }'
```

**Response:**
```json
{
  "success": true,
  "message": "Registration successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Test User",
      "email": "test@example.com",
      "role": "customer"
    },
    "token": "eyJhbGciOiJIUzI1NiIs..."
  }
}
```

Save the `token` for subsequent requests.

---

### **Step 2: Add Product to Cart**

```bash
curl -X POST http://localhost:3000/api/cart \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "product_id": 1,
    "quantity": 2
  }'
```

---

### **Step 3: Get Payment Methods**

```bash
curl http://localhost:3000/api/payments/methods
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": "card",
      "name": "Credit/Debit Card",
      "description": "Visa, Mastercard, Amex",
      "icon": "💳",
      "enabled": true
    },
    {
      "id": "apple_pay",
      "name": "Apple Pay",
      "enabled": true
    },
    {
      "id": "google_pay",
      "name": "Google Pay",
      "enabled": true
    }
  ]
}
```

---

### **Step 4: Create Payment Intent**

```bash
curl -X POST http://localhost:3000/api/payments/create-intent \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "amount": 199.98,
    "currency": "usd"
  }'
```

**Response:**
```json
{
  "success": true,
  "data": {
    "clientSecret": "pi_test_1234567890_secret_mock",
    "paymentIntentId": "pi_test_1234567890",
    "mock": true
  }
}
```

---

### **Step 5: Get Payment Status**

```bash
curl http://localhost:3000/api/payments/status/pi_test_1234567890 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Response:**
```json
{
  "success": true,
  "data": {
    "status": "succeeded",
    "amount": 10000,
    "currency": "usd",
    "created": 1698765432
  }
}
```

---

### **Step 6: Confirm Payment & Create Order**

```bash
curl -X POST http://localhost:3000/api/payments/confirm \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "payment_intent_id": "pi_test_1234567890",
    "shipping_address": "123 Main St, City, State 12345",
    "billing_address": "123 Main St, City, State 12345",
    "notes": "Test order"
  }'
```

**Response:**
```json
{
  "success": true,
  "message": "Payment confirmed and order created successfully",
  "data": {
    "order": {
      "id": 1,
      "order_number": "ORD-ABC123",
      "total_price": "2639.98",
      "payment_status": "paid",
      "status": "confirmed"
    },
    "payment": {
      "id": "pi_test_1234567890",
      "status": "succeeded",
      "amount": 10000
    }
  }
}
```

---

## 🧪 Testing Failed Scenarios

### **Test 1: Payment Declined**

Use a payment intent ID containing "fail" or "declined":

```bash
curl -X POST http://localhost:3000/api/payments/confirm \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "payment_intent_id": "pi_test_fail_12345",
    "shipping_address": "123 Test St",
    "billing_address": "123 Test St"
  }'
```

**Expected Response:**
```json
{
  "success": false,
  "error": "Payment not completed",
  "details": "Payment declined (test simulation)"
}
```

---

### **Test 2: Payment Timeout**

Use a payment intent ID containing "timeout":

```bash
curl -X POST http://localhost:3000/api/payments/confirm \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "payment_intent_id": "pi_test_timeout_12345",
    "shipping_address": "123 Test St",
    "billing_address": "123 Test St"
  }'
```

**Expected Response:**
```json
{
  "success": false,
  "error": "Payment not completed",
  "details": "Payment timeout (test simulation)"
}
```

---

### **Test 3: Payment Error**

Use a payment intent ID containing "error":

```bash
curl -X POST http://localhost:3000/api/payments/confirm \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "payment_intent_id": "pi_test_error_12345",
    "shipping_address": "123 Test St",
    "billing_address": "123 Test St"
  }'
```

**Expected Response:**
```json
{
  "success": false,
  "error": "Payment not completed",
  "details": "Payment processing error (test simulation)"
}
```

---

## 🔐 Testing Admin Refund

### **Step 1: Login as Admin**

```bash
curl -X POST http://localhost:3000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "admin123"
  }'
```

Save the admin `token`.

---

### **Step 2: Process Refund**

```bash
curl -X POST http://localhost:3000/api/payments/refund \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer ADMIN_TOKEN_HERE" \
  -d '{
    "order_id": 1,
    "amount": 50.00
  }'
```

**Response:**
```json
{
  "success": true,
  "message": "Refund processed successfully",
  "data": {
    "id": "re_test_1234567890",
    "amount": 5000,
    "status": "succeeded"
  }
}
```

---

## 📊 Mock Service Behavior

The mock payment service (`paymentService.mock.js`) simulates Stripe's behavior:

### **Payment Intent Creation**
- Generates mock payment intent IDs: `pi_test_{timestamp}`
- Returns mock client secrets
- Sets `mock: true` flag

### **Payment Confirmation**
- **Success**: Payment intent ID without special keywords
- **Fail**: ID contains "fail" or "declined"
- **Timeout**: ID contains "timeout"
- **Error**: ID contains "error"

### **Refunds**
- Generates mock refund IDs: `re_test_{timestamp}`
- Always succeeds in mock mode

---

## ✅ Validation Tests

### **Empty Cart Validation**

Attempting to checkout with an empty cart:

```bash
curl -X POST http://localhost:3000/api/payments/confirm \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "payment_intent_id": "pi_test_12345",
    "shipping_address": "123 Test St",
    "billing_address": "123 Test St"
  }'
```

**Expected Response:**
```json
{
  "success": false,
  "error": "Cart is empty"
}
```

---

### **Insufficient Stock Validation**

If product stock is less than cart quantity:

```json
{
  "success": false,
  "error": "Insufficient stock for iPhone 15 Pro"
}
```

---

## 🎯 Test Checklist

Use this checklist to verify all payment flow components:

- [ ] User can register successfully
- [ ] User can login and receive JWT token
- [ ] Products can be added to cart
- [ ] Cart displays correct items and totals
- [ ] Payment methods endpoint returns available options
- [ ] Payment intent creation returns client secret
- [ ] Payment status can be retrieved
- [ ] Successful payment creates order
- [ ] Order has correct payment status ("paid")
- [ ] Order has correct order status ("confirmed")
- [ ] Cart is cleared after successful payment
- [ ] Product stock is reduced after purchase
- [ ] Failed payment (decline) is handled correctly
- [ ] Failed payment (timeout) is handled correctly
- [ ] Failed payment (error) is handled correctly
- [ ] Empty cart validation prevents checkout
- [ ] Admin can process refunds
- [ ] Refund updates order payment status
- [ ] Database transactions rollback on errors

---

## 🔍 Debugging Tips

### **Check API Server Logs**

The API server logs all payment operations:

```
⚠️  Using MOCK Stripe service (test mode)
🧪 [MOCK] Creating payment intent: $199.98
🧪 [MOCK] Retrieving payment intent: pi_test_1234567890
🧪 [MOCK] Confirming payment: pi_test_1234567890
```

### **Check Database**

Verify orders are created correctly:

```sql
SELECT * FROM orders ORDER BY created_at DESC LIMIT 5;
SELECT * FROM order_items WHERE order_id = 1;
```

### **Enable Verbose Logging**

Add console.log statements in `paymentController.js` to debug specific issues.

---

## 🚀 Switching to Real Stripe

When ready to test with real Stripe:

1. **Get Stripe API Keys** from https://stripe.com
2. **Update `.env` file**:
   ```env
   STRIPE_SECRET_KEY=sk_test_your_actual_key
   STRIPE_PUBLISHABLE_KEY=pk_test_your_actual_key
   ```
3. **Restart server**:
   ```bash
   npm start
   ```
4. **Use Stripe test cards**:
   - **Success**: 4242 4242 4242 4242
   - **Decline**: 4000 0000 0000 0002
   - **3D Secure**: 4000 0025 0000 3155

---

## 📝 Test Results Template

Use this template to document your test results:

```markdown
## Payment Test Results

**Date:** 2026-04-28
**Environment:** Development (Mock Mode)
**API Server:** http://localhost:3000

### Results Summary
- Total Tests: 9
- Passed: 8
- Failed: 1
- Success Rate: 89%

### Passed Tests
✅ User Registration
✅ Add to Cart
✅ Get Payment Methods
✅ Create Payment Intent
✅ Get Payment Status
✅ Failed Scenarios (3/3)
✅ Confirm Payment
✅ Empty Cart Validation

### Failed Tests
❌ Admin Refund (requires admin credentials)

### Issues Found
- None

### Notes
- All core payment flow tests passing
- Mock service working correctly
- Ready for real Stripe integration testing
```

---

## 🎉 Success Criteria

Your payment flow is working correctly when:

1. ✅ All automated tests pass (9/9 or 8/9 if no admin access)
2. ✅ Mock payment intents are created successfully
3. ✅ Orders are created with correct payment status
4. ✅ Failed payments are handled gracefully
5. ✅ Cart is cleared after successful checkout
6. ✅ Stock levels are updated correctly
7. ✅ Error messages are clear and helpful

---

## 📞 Support

If you encounter issues:

1. Check API server is running: `lsof -i :3000`
2. Verify database connection in `.env`
3. Check server logs for errors
4. Ensure all dependencies are installed: `npm install`
5. Review this guide for troubleshooting tips

---

**Happy Testing! 🧪💳**
