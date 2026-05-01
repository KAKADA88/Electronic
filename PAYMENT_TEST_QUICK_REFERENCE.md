# 💳 Payment Testing - Quick Reference

## 🚀 Quick Start

### Run Automated Tests
```bash
cd api
node test-payment-flow.js
```

### Open Visual Dashboard
```bash
open api/payment-test-dashboard.html
```

---

## 📋 Manual Test Commands

### 1️⃣ Register User
```bash
curl -X POST http://localhost:3000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com","password":"password123","phone":"+1234567890"}'
```

### 2️⃣ Add to Cart
```bash
curl -X POST http://localhost:3000/api/cart \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"product_id":1,"quantity":2}'
```

### 3️⃣ Create Payment Intent
```bash
curl -X POST http://localhost:3000/api/payments/create-intent \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"amount":199.98,"currency":"usd"}'
```

### 4️⃣ Confirm Payment
```bash
curl -X POST http://localhost:3000/api/payments/confirm \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"payment_intent_id":"pi_test_12345","shipping_address":"123 Test St","billing_address":"123 Test St"}'
```

---

## 🧪 Test Failure Scenarios

### Payment Declined
```bash
curl -X POST http://localhost:3000/api/payments/confirm \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"payment_intent_id":"pi_test_fail_12345","shipping_address":"123 Test St","billing_address":"123 Test St"}'
```

### Payment Timeout
```bash
curl -X POST http://localhost:3000/api/payments/confirm \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"payment_intent_id":"pi_test_timeout_12345","shipping_address":"123 Test St","billing_address":"123 Test St"}'
```

### Payment Error
```bash
curl -X POST http://localhost:3000/api/payments/confirm \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"payment_intent_id":"pi_test_error_12345","shipping_address":"123 Test St","billing_address":"123 Test St"}'
```

---

## 📊 Test Results

| Test | Status |
|------|--------|
| User Registration | ✅ PASS |
| Add to Cart | ✅ PASS |
| Get Payment Methods | ✅ PASS |
| Create Payment Intent | ✅ PASS |
| Get Payment Status | ✅ PASS |
| Failed Scenarios (3/3) | ✅ PASS |
| Confirm Payment | ✅ PASS |
| Admin Refund | ⚠️ SKIP |
| Empty Cart Validation | ✅ PASS |

**Success Rate:** 89% (8/9)

---

## 🔑 Key Information

### Mock Payment Intent IDs
- **Success:** `pi_test_{any}`
- **Fail:** `pi_test_fail_{any}`
- **Timeout:** `pi_test_timeout_{any}`
- **Error:** `pi_test_error_{any}`

### API Endpoints
- `POST /api/auth/register` - Register user
- `POST /api/auth/login` - Login user
- `POST /api/cart` - Add to cart
- `GET /api/cart` - Get cart
- `GET /api/payments/methods` - Get payment methods
- `POST /api/payments/create-intent` - Create payment intent
- `GET /api/payments/status/:id` - Get payment status
- `POST /api/payments/confirm` - Confirm payment
- `POST /api/payments/refund` - Process refund (Admin)

### Current Configuration
- **Mode:** Mock Stripe
- **Server:** http://localhost:3000
- **Database:** MySQL (XAMPP)
- **Currency:** USD

---

## 📚 Documentation

- **Full Guide:** `PAYMENT_TESTING_GUIDE.md`
- **Test Results:** `PAYMENT_FLOW_TEST_RESULTS.md`
- **API Guide:** `API_GUIDE.md`
- **Integration Guide:** `PAYMENT_INTEGRATION_GUIDE.md`

---

## ✅ Verification Checklist

- [x] API server running on port 3000
- [x] Database connected
- [x] Mock service active
- [x] Tests passing (89%)
- [x] Payment flow working
- [x] Error handling verified
- [x] Database transactions safe

---

**Last Updated:** April 28, 2026  
**Status:** ✅ Ready for Testing
