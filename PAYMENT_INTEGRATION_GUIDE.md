# 💳 Payment Gateway Integration Guide

## Overview

Your e-commerce platform now has **Stripe payment gateway** integration with support for:
- ✅ Credit/Debit Cards (Visa, Mastercard, Amex)
- ✅ Apple Pay
- ✅ Google Pay
- ✅ Payment intents for secure checkout
- ✅ Webhook handling for payment events
- ✅ Refund processing
- ✅ Payment status tracking

---

## 🚀 Quick Setup (3 Steps)

### **Step 1: Get Stripe API Keys**

1. Create account at: https://stripe.com
2. Go to Dashboard → Developers → API keys
3. Copy your keys:
   - **Publishable Key**: `pk_test_...`
   - **Secret Key**: `sk_test_...`

### **Step 2: Configure Environment**

Edit `api/.env`:

```env
# Payment Gateway Configuration (Stripe)
STRIPE_SECRET_KEY=sk_test_your_actual_secret_key
STRIPE_PUBLISHABLE_KEY=pk_test_your_actual_publishable_key
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret
```

### **Step 3: Restart API Server**

```bash
cd api
npm start
```

---

## 📋 API Endpoints

### **1. Get Payment Methods** (Public)
```bash
GET /api/payments/methods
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

### **2. Create Payment Intent** (Protected)
```bash
POST /api/payments/create-intent
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "amount": 3739.97,
  "currency": "usd"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "clientSecret": "pi_xxx_secret_yyy",
    "paymentIntentId": "pi_1234567890"
  }
}
```

---

### **3. Confirm Payment & Complete Order** (Protected)
```bash
POST /api/payments/confirm
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "payment_intent_id": "pi_1234567890",
  "shipping_address": "123 Main St, City, State 12345",
  "billing_address": "123 Main St, City, State 12345",
  "notes": "Please deliver before 5 PM"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Payment confirmed and order created successfully",
  "data": {
    "order": {
      "id": 3,
      "order_number": "ORD-ABC123",
      "total_price": "3739.97",
      "payment_status": "paid",
      "status": "confirmed"
    },
    "payment": {
      "id": "pi_1234567890",
      "status": "succeeded",
      "amount": 373997
    }
  }
}
```

---

### **4. Get Payment Status** (Protected)
```bash
GET /api/payments/status/pi_1234567890
Authorization: Bearer YOUR_TOKEN
```

**Response:**
```json
{
  "success": true,
  "data": {
    "status": "succeeded",
    "amount": 373997,
    "currency": "usd",
    "created": 1698765432
  }
}
```

---

### **5. Process Refund** (Admin Only)
```bash
POST /api/payments/refund
Authorization: Bearer ADMIN_TOKEN
Content-Type: application/json

{
  "order_id": 3,
  "amount": 100.00
}
```

**Response:**
```json
{
  "success": true,
  "message": "Refund processed successfully",
  "data": {
    "id": "re_1234567890",
    "amount": 10000,
    "status": "succeeded"
  }
}
```

---

### **6. Stripe Webhook** (Automatic)
```bash
POST /api/payments/webhook
Content-Type: application/json
Stripe-Signature: t=...,v1=...
```

**Handled Events:**
- ✅ `payment_intent.succeeded` - Payment completed
- ✅ `payment_intent.payment_failed` - Payment failed
- ✅ `charge.refunded` - Refund processed

---

## 💻 Frontend Integration Example

### **HTML/JavaScript Example**

```html
<!DOCTYPE html>
<html>
<head>
    <title>Checkout with Stripe</title>
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
    <h2>Checkout</h2>
    <form id="payment-form">
        <div id="card-element">
            <!-- Stripe Card Element will be inserted here -->
        </div>
        <button id="submit-button">Pay $3,739.97</button>
        <div id="error-message"></div>
    </form>

    <script>
        const stripe = Stripe('pk_test_your_publishable_key');
        const API_URL = 'http://localhost:3000/api';
        const token = localStorage.getItem('token');

        // Create payment intent
        async function createPaymentIntent() {
            const response = await fetch(`${API_URL}/payments/create-intent`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({
                    amount: 3739.97,
                    currency: 'usd'
                })
            });

            const data = await response.json();
            return data.data.clientSecret;
        }

        // Confirm payment
        async function confirmPayment(paymentIntentId) {
            const response = await fetch(`${API_URL}/payments/confirm`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({
                    payment_intent_id: paymentIntentId,
                    shipping_address: '123 Main St, City',
                    billing_address: '123 Main St, City',
                    notes: 'Please deliver ASAP'
                })
            });

            return await response.json();
        }

        // Handle form submission
        document.getElementById('payment-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const clientSecret = await createPaymentIntent();
            
            const { error, paymentIntent } = await stripe.confirmCardPayment(clientSecret, {
                payment_method: {
                    card: cardElement,
                    billing_details: {
                        name: 'Customer Name',
                        email: 'customer@example.com'
                    }
                }
            });

            if (error) {
                document.getElementById('error-message').textContent = error.message;
            } else if (paymentIntent.status === 'succeeded') {
                // Confirm order on backend
                const result = await confirmPayment(paymentIntent.id);
                
                if (result.success) {
                    alert('Payment successful! Order created.');
                    window.location.href = `/order-confirmation.html?id=${result.data.order.id}`;
                }
            }
        });
    </script>
</body>
</html>
```

---

### **React Integration Example**

```jsx
import React, { useState } from 'react';
import { loadStripe } from '@stripe/stripe-js';
import { Elements, CardElement, useStripe, useElements } from '@stripe/react-stripe-js';

const stripePromise = loadStripe('pk_test_your_publishable_key');

function CheckoutForm() {
  const stripe = useStripe();
  const elements = useElements();
  const [error, setError] = useState(null);
  const [processing, setProcessing] = useState(false);

  const handleSubmit = async (event) => {
    event.preventDefault();
    setProcessing(true);

    // Step 1: Create payment intent
    const response = await fetch('http://localhost:3000/api/payments/create-intent', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      },
      body: JSON.stringify({ amount: 3739.97 })
    });

    const { data: { clientSecret } } = await response.json();

    // Step 2: Confirm payment
    const { error, paymentIntent } = await stripe.confirmCardPayment(clientSecret, {
      payment_method: {
        card: elements.getElement(CardElement)
      }
    });

    if (error) {
      setError(error.message);
      setProcessing(false);
    } else if (paymentIntent.status === 'succeeded') {
      // Step 3: Confirm order
      await fetch('http://localhost:3000/api/payments/confirm', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        },
        body: JSON.stringify({
          payment_intent_id: paymentIntent.id,
          shipping_address: '123 Main St'
        })
      });

      alert('Payment successful!');
    }
  };

  return (
    <form onSubmit={handleSubmit}>
      <CardElement />
      {error && <div>{error}</div>}
      <button type="submit" disabled={!stripe || processing}>
        {processing ? 'Processing...' : 'Pay Now'}
      </button>
    </form>
  );
}

export default function Checkout() {
  return (
    <Elements stripe={stripePromise}>
      <CheckoutForm />
    </Elements>
  );
}
```

---

## 🧪 Testing

### **Test Card Numbers**

| Card Number | Description |
|-------------|-------------|
| 4242 4242 4242 4242 | Success |
| 4000 0000 0000 9995 | Declined (insufficient funds) |
| 4000 0000 0000 0002 | Declined (card declined) |
| 4000 0025 0000 3155 | Requires 3D Secure |

**Other Test Details:**
- **Expiry:** Any future date
- **CVC:** Any 3 digits
- **ZIP:** Any valid ZIP code

---

## 📊 Payment Flow

```
1. User clicks "Checkout"
   ↓
2. Create Payment Intent (Backend)
   ↓
3. Display Stripe Payment Form (Frontend)
   ↓
4. User enters card details
   ↓
5. Stripe processes payment
   ↓
6. Confirm Payment (Backend)
   ↓
7. Create Order & Clear Cart
   ↓
8. Show Confirmation
   ↓
9. Webhook confirms payment
```

---

## 🔐 Security Features

- ✅ **PCI Compliance** - Card data never touches your server
- ✅ **Payment Intents** - Stripe's secure payment flow
- ✅ **3D Secure** - Additional authentication layer
- ✅ **Webhook Verification** - Validates Stripe signatures
- ✅ **JWT Authentication** - Protected endpoints
- ✅ **Transaction Safety** - Database rollbacks on failure

---

## 💡 Best Practices

1. **Always use HTTPS** in production
2. **Never store card details** on your server
3. **Use webhooks** to handle async payment events
4. **Implement idempotency** to prevent duplicate charges
5. **Log all payment events** for debugging
6. **Test thoroughly** with Stripe test mode
7. **Set up Stripe alerts** for suspicious activity

---

## 📝 Database Schema

### **Orders Table - Payment Fields**

```sql
payment_method VARCHAR(50)          -- 'stripe', 'paypal', etc.
payment_status ENUM('pending','paid','failed','refunded')
payment_intent_id VARCHAR(255)      -- Stripe payment intent ID
```

---

## 🚨 Error Handling

### **Common Errors:**

```javascript
// Insufficient funds
{
  "success": false,
  "error": "Your card has insufficient funds."
}

// Card declined
{
  "success": false,
  "error": "Your card was declined."
}

// Invalid payment intent
{
  "success": false,
  "error": "No such payment_intent: 'pi_invalid'"
}
```

---

## 🎯 Next Steps

1. ✅ Get Stripe API keys
2. ✅ Update `.env` file
3. ✅ Test with test cards
4. ✅ Implement frontend payment form
5. ✅ Set up webhooks in Stripe Dashboard
6. ✅ Deploy to production
7. ✅ Switch to live API keys

---

## 📞 Support

- **Stripe Docs:** https://stripe.com/docs
- **API Reference:** https://stripe.com/docs/api
- **Support:** https://support.stripe.com

---

**Payment gateway integration complete! 🎉**
