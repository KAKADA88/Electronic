# 🚀 Order & Payment API Documentation

Complete API documentation for checkout, KHQR payment, and order management.

---

## 📋 **Table of Contents**

1. [Checkout API](#checkout-api)
2. [Payment Confirmation](#payment-confirmation)
3. [QR Code Generation](#qr-code-generation)
4. [Admin Payment Management](#admin-payment-management)
5. [Payment Methods](#payment-methods)
6. [Payment Statuses](#payment-statuses)
7. [Order Statuses](#order-statuses)
8. [Example Flows](#example-flows)

---

## 💳 **Checkout API**

### **POST** `/api/orders/checkout`

Create a new order from cart items.

**Authentication:** Required (Bearer Token)

#### **Request Body:**
```json
{
  "shipping_address": "123 Street, Phnom Penh, Cambodia",
  "billing_address": "123 Street, Phnom Penh, Cambodia",
  "payment_method": "aba_khqr",
  "notes": "Please deliver in the morning"
}
```

#### **Supported Payment Methods:**
- `khqr` - KHQR Payment
- `aba_khqr` - ABA Pay (KHQR)
- `cod` - Cash on Delivery
- `bank_transfer` - Bank Transfer
- `wing` - Wing Transfer
- `acleda` - ACLEDA Bank
- `stripe` - Stripe (Credit Card)
- `paypal` - PayPal

#### **Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Order placed successfully",
  "data": {
    "id": 55,
    "order_number": "ORD-20260428-1234",
    "user_id": 1,
    "subtotal": 20.00,
    "tax": 2.00,
    "shipping_cost": 3.50,
    "total_price": 25.50,
    "payment_method": "aba_khqr",
    "payment_status": "pending",
    "status": "pending",
    "shipping_address": "123 Street, Phnom Penh, Cambodia",
    "billing_address": "123 Street, Phnom Penh, Cambodia",
    "notes": "Please deliver in the morning",
    "created_at": "2026-04-28T10:30:00Z",
    "items": [
      {
        "id": 101,
        "order_id": 55,
        "product_id": 101,
        "product_name": "Wireless Mouse",
        "product_sku": "WM-001",
        "quantity": 2,
        "price": 10.00,
        "total": 20.00
      }
    ],
    "qrCodeUrl": "http://localhost:3000/uploads/khqr-demo.png"
  }
}
```

#### **Error Responses:**

**400 - Cart Empty:**
```json
{
  "success": false,
  "error": "Cart is empty"
}
```

**400 - Insufficient Stock:**
```json
{
  "success": false,
  "error": "Insufficient stock for Wireless Mouse"
}
```

**400 - Invalid Payment Method:**
```json
{
  "success": false,
  "error": "Invalid payment method. Supported: KHQR, ABA_KHQR, COD, BANK_TRANSFER, WING, ACLEDA, STRIPE, PAYPAL"
}
```

---

## 💰 **Payment Confirmation**

### **POST** `/api/payments/order-confirm`

Confirm payment by uploading receipt (for Bank Transfer, KHQR).

**Authentication:** Required (Bearer Token)

#### **Request Body:**
```json
{
  "orderId": 55,
  "receiptImage": "receipt_1234567890.jpg"
}
```

#### **Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Payment receipt uploaded successfully. Awaiting admin confirmation.",
  "data": {
    "id": 55,
    "order_number": "ORD-20260428-1234",
    "payment_status": "waiting_confirmation",
    "receipt_image": "receipt_1234567890.jpg",
    "total_price": 25.50,
    "payment_method": "bank_transfer",
    "updated_at": "2026-04-28T10:35:00Z"
  }
}
```

#### **Error Responses:**

**404 - Order Not Found:**
```json
{
  "success": false,
  "error": "Order not found"
}
```

**400 - Already Paid:**
```json
{
  "success": false,
  "error": "Payment already confirmed"
}
```

---

## 📱 **QR Code Generation**

### **GET** `/api/orders/:id/qr`

Get QR code for KHQR-based payments.

**Authentication:** Required (Bearer Token)

#### **Success Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "orderId": 55,
    "orderNumber": "ORD-20260428-1234",
    "totalAmount": 25.50,
    "paymentMethod": "aba_khqr",
    "paymentStatus": "pending",
    "qrCodeUrl": "http://localhost:3000/uploads/khqr-demo.png",
    "qrPayload": {
      "amount": 25.50,
      "currency": "USD",
      "merchantName": "E-Commerce Store",
      "orderId": "ORD-20260428-1234",
      "reference": "ORD00000055"
    }
  }
}
```

#### **Error Responses:**

**404 - Order Not Found:**
```json
{
  "success": false,
  "error": "Order not found"
}
```

**400 - QR Not Available:**
```json
{
  "success": false,
  "error": "QR code not available for this payment method"
}
```

---

## 👨‍💼 **Admin Payment Management**

### **PATCH** `/api/admin/orders/:id/payment`

Update order payment status (Admin only).

**Authentication:** Required + Admin Role

#### **Request Body:**
```json
{
  "paymentStatus": "paid",
  "payment_method": "aba_khqr",
  "transaction_id": "TXN123456789"
}
```

#### **Supported Payment Statuses:**
- `pending` - Awaiting payment
- `waiting_confirmation` - Receipt uploaded, awaiting verification
- `paid` - Payment confirmed
- `failed` - Payment failed
- `cod_pending` - Cash on Delivery pending
- `refunded` - Payment refunded

#### **Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Payment status updated to paid",
  "data": {
    "id": 55,
    "order_number": "ORD-20260428-1234",
    "payment_status": "paid",
    "payment_method": "aba_khqr",
    "transaction_id": "TXN123456789",
    "status": "processing",
    "total_price": 25.50,
    "customer_name": "John Doe",
    "customer_email": "john@example.com",
    "updated_at": "2026-04-28T10:40:00Z"
  }
}
```

#### **Error Responses:**

**400 - Invalid Status:**
```json
{
  "success": false,
  "error": "Invalid payment status. Valid values: pending, waiting_confirmation, paid, failed, cod_pending, refunded"
}
```

**404 - Order Not Found:**
```json
{
  "success": false,
  "error": "Order not found"
}
```

---

### **GET** `/api/admin/orders/payment/:status`

Get all orders by payment status (Admin only).

**Authentication:** Required + Admin Role

#### **Example:**
```
GET /api/admin/orders/payment/waiting_confirmation
```

#### **Success Response (200 OK):**
```json
{
  "success": true,
  "count": 5,
  "data": [
    {
      "id": 55,
      "order_number": "ORD-20260428-1234",
      "payment_status": "waiting_confirmation",
      "payment_method": "bank_transfer",
      "total_price": 25.50,
      "customer_name": "John Doe",
      "customer_email": "john@example.com",
      "receipt_image": "receipt_1234567890.jpg",
      "created_at": "2026-04-28T10:30:00Z"
    }
  ]
}
```

---

## 💳 **Payment Methods**

| Method Code | Display Name | Description | QR Available |
|------------|--------------|-------------|--------------|
| `khqr` | KHQR | KHQR Standard Payment | ✅ Yes |
| `aba_khqr` | ABA Pay | ABA Bank KHQR | ✅ Yes |
| `wing` | Wing | Wing Transfer | ✅ Yes |
| `acleda` | ACLEDA | ACLEDA Bank | ✅ Yes |
| `cod` | Cash on Delivery | Pay on delivery | ❌ No |
| `bank_transfer` | Bank Transfer | Manual bank transfer | ❌ No |
| `stripe` | Credit Card | Stripe payment | ❌ No |
| `paypal` | PayPal | PayPal payment | ❌ No |

---

## 📊 **Payment Statuses**

| Status | Description | When Used |
|--------|-------------|-----------|
| `pending` | Awaiting payment | Initial state for KHQR/Bank Transfer |
| `waiting_confirmation` | Receipt uploaded | After user uploads payment proof |
| `paid` | Payment confirmed | After admin verifies payment |
| `failed` | Payment failed | Payment verification rejected |
| `cod_pending` | COD pending | Cash on Delivery order placed |
| `refunded` | Payment refunded | Order refunded |

---

## 📦 **Order Statuses**

| Status | Description | When Used |
|--------|-------------|-----------|
| `pending` | Order placed | Initial state |
| `processing` | Being prepared | After payment confirmed |
| `shipped` | On the way | Order dispatched |
| `delivered` | Received | Order completed |
| `cancelled` | Order cancelled | User/admin cancelled |

---

## 🔄 **Example Flows**

### **Flow 1: KHQR Payment**

```javascript
// Step 1: Checkout with KHQR
POST /api/orders/checkout
{
  "shipping_address": "Phnom Penh",
  "payment_method": "aba_khqr"
}

// Response:
{
  "data": {
    "id": 55,
    "payment_status": "pending",
    "qrCodeUrl": "http://localhost:3000/uploads/khqr-demo.png"
  }
}

// Step 2: Get QR Code (optional, already in checkout response)
GET /api/orders/55/qr

// Response:
{
  "data": {
    "qrCodeUrl": "...",
    "qrPayload": {
      "amount": 25.50,
      "reference": "ORD00000055"
    }
  }
}

// Step 3: User scans QR and pays

// Step 4: User confirms payment (optional)
POST /api/payments/order-confirm
{
  "orderId": 55,
  "receiptImage": "screenshot.jpg"
}

// Response:
{
  "message": "Payment receipt uploaded successfully. Awaiting admin confirmation.",
  "data": {
    "payment_status": "waiting_confirmation"
  }
}

// Step 5: Admin verifies payment (Admin only)
PATCH /api/admin/orders/55/payment
{
  "paymentStatus": "paid",
  "transaction_id": "TXN123456"
}

// Response:
{
  "message": "Payment status updated to paid",
  "data": {
    "payment_status": "paid",
    "status": "processing"
  }
}
```

---

### **Flow 2: Cash on Delivery (COD)**

```javascript
// Step 1: Checkout with COD
POST /api/orders/checkout
{
  "shipping_address": "Phnom Penh",
  "payment_method": "cod"
}

// Response:
{
  "data": {
    "id": 56,
    "payment_status": "cod_pending",
    "status": "pending"
  }
}

// Step 2: Admin confirms order (Admin only)
PATCH /api/admin/orders/56/payment
{
  "paymentStatus": "cod_pending"
}

// Step 3: Admin marks as delivered after receiving cash
PATCH /api/admin/orders/56/payment
{
  "paymentStatus": "paid"
}
```

---

### **Flow 3: Bank Transfer**

```javascript
// Step 1: Checkout with Bank Transfer
POST /api/orders/checkout
{
  "shipping_address": "Phnom Penh",
  "payment_method": "bank_transfer"
}

// Response:
{
  "data": {
    "id": 57,
    "payment_status": "pending",
    "qrCodeUrl": null  // No QR for bank transfer
  }
}

// Step 2: User transfers money to bank account
// (Display bank details from order confirmation page)

// Step 3: User uploads receipt
POST /api/payments/order-confirm
{
  "orderId": 57,
  "receiptImage": "bank_receipt.jpg"
}

// Response:
{
  "data": {
    "payment_status": "waiting_confirmation",
    "receipt_image": "bank_receipt.jpg"
  }
}

// Step 4: Admin verifies receipt (Admin only)
PATCH /api/admin/orders/57/payment
{
  "paymentStatus": "paid",
  "transaction_id": "BANK123456"
}

// Response:
{
  "message": "Payment status updated to paid"
}
```

---

## 🔧 **Implementation Notes**

### **QR Code Integration (Production)**

Currently using demo QR code. For production:

```javascript
// Integrate with actual KHQR API
const khqrService = require('../services/khqrService');

// Generate dynamic QR
const qrData = await khqrService.generateQR({
  amount: order.total_price,
  currency: 'USD',
  merchantId: 'YOUR_MERCHANT_ID',
  orderId: order.order_number,
  reference: `ORD${String(order.id).padStart(8, '0')}`
});

qrCodeUrl = qrData.qrImage;
```

### **Database Schema**

```sql
ALTER TABLE orders 
ADD COLUMN receipt_image VARCHAR(255) NULL,
ADD COLUMN transaction_id VARCHAR(100) NULL;
```

### **Security Considerations**

1. ✅ All endpoints require authentication
2. ✅ Admin endpoints require admin role
3. ✅ Users can only access their own orders
4. ✅ Transaction IDs stored for audit trail
5. ✅ Receipt images stored securely
6. ✅ Payment status validation

---

## 📞 **Support**

For API issues or questions:
- Email: support@ecommerce.com
- Documentation: `/api/docs`

---

**Version:** 1.0.0  
**Last Updated:** April 28, 2026
