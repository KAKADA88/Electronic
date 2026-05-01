# 🔑 Stripe API Key Setup Guide

## Overview

This guide will walk you through obtaining Stripe API keys and configuring your e-commerce application for real payment testing.

---

## 📋 Prerequisites

- ✅ Stripe Account (https://stripe.com)
- ✅ Node.js API server running
- ✅ MySQL database configured
- ✅ Application working in mock mode

---

## 🚀 Step-by-Step Guide

### **Step 1: Create/Access Your Stripe Account**

1. **Sign Up** (if you don't have an account):
   - Go to: https://dashboard.stripe.com/register
   - Fill in your details:
     - Email address
     - Password
     - Country
   - Verify your email

2. **Log In** to your Stripe Dashboard:
   - Go to: https://dashboard.stripe.com/login

---

### **Step 2: Navigate to API Keys**

1. In the Stripe Dashboard, look at the left sidebar
2. Click on **"Developers"** (hammer icon 🔨)
3. Select **"API keys"** from the submenu

   **Direct URL:** https://dashboard.stripe.com/apikeys

---

### **Step 3: Understand Key Types**

You'll see two types of keys:

#### **Publishable Key** (`pk_test_...` or `pk_live_...`)
- ✅ Safe to use in frontend code
- ✅ Identifies your account to Stripe
- ❌ Cannot be used to charge cards
- 📝 Used in: HTML/JavaScript, React, mobile apps

#### **Secret Key** (`sk_test_...` or `sk_live_...`)
- ⚠️ **NEVER** share publicly or commit to Git
- ⚠️ **NEVER** expose in frontend code
- ✅ Used for server-side API calls
- ✅ Can create charges, refunds, customers
- 🔒 Must be kept secure at all times
- 📝 Used in: Backend code, `.env` file

---

### **Step 4: Test Mode vs Live Mode**

#### **Test Mode** (Recommended for Development)
- Toggle switch at the top of dashboard: **"Test Mode"** (blue background)
- Keys start with: `pk_test_` and `sk_test_`
- ✅ Use test card numbers (no real money)
- ✅ Safe for development and testing
- ✅ Create unlimited test transactions

#### **Live Mode** (Production Only)
- Toggle switch: **"Live Mode"** (green background)
- Keys start with: `pk_live_` and `sk_live_`
- ⚠️ **REAL money transactions**
- ⚠️ Requires completed Stripe activation
- ⚠️ Only use when ready for production

**🎯 For Now:** Keep "Test Mode" enabled!

---

### **Step 5: Copy Your Test Keys**

With **Test Mode** enabled:

1. **Copy Publishable Key**:
   - Look for: **"Publishable key"**
   - Format: `pk_test_XXXXXXXXXXXXXXXXXXXXXXXX`
   - Click the copy icon 📋

2. **Reveal & Copy Secret Key**:
   - Look for: **"Secret key"**
   - Click **"Reveal test key"** button
   - Format: `sk_test_XXXXXXXXXXXXXXXXXXXXXXXX`
   - Click the copy icon 📋

3. **(Optional) Create Webhook Secret**:
   - Go to: **Developers → Webhooks**
   - Click **"Add endpoint"**
   - Endpoint URL: `http://localhost:3000/api/payments/webhook`
   - Select events:
     - ✅ `payment_intent.succeeded`
     - ✅ `payment_intent.payment_failed`
     - ✅ `charge.refunded`
   - Click **"Add endpoint"**
   - Copy the **"Signing secret"** (starts with `whsec_...`)

---

## 🔧 Step 6: Configure Your Application

### **Option A: Manual Configuration**

1. **Open** the `.env` file:
   ```
   /Applications/XAMPP/xamppfiles/htdocs/commerce/api/.env
   ```

2. **Find** these lines:
   ```env
   # Payment Gateway Configuration (Stripe)
   STRIPE_SECRET_KEY=sk_test_your_secret_key_here
   STRIPE_PUBLISHABLE_KEY=pk_test_your_publishable_key_here
   STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret_here
   ```

3. **Replace** with your actual keys:
   ```env
   # Payment Gateway Configuration (Stripe)
   STRIPE_SECRET_KEY=sk_test_YOUR_ACTUAL_SECRET_KEY
   STRIPE_PUBLISHABLE_KEY=pk_test_YOUR_ACTUAL_PUBLISHABLE_KEY
   STRIPE_WEBHOOK_SECRET=whsec_YOUR_ACTUAL_WEBHOOK_SECRET
   ```

4. **Save** the file

---

### **Option B: Use Setup Script**

Run the interactive setup script:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/commerce/api
node setup-stripe-keys.js
```

The script will:
- ✅ Prompt you for each key
- ✅ Validate key formats
- ✅ Update `.env` file automatically
- ✅ Create backup of old configuration
- ✅ Test the connection

---

## ✅ Step 7: Verify Configuration

### **Test 1: Check Mode**

Start your API server and look for the mode indicator:

```bash
cd api
npm start
```

**Expected Output (Mock Mode):**
```
⚠️  Using MOCK Stripe service (test mode)
```

**Expected Output (Real Stripe):**
```
✅ Using REAL Stripe API
```

---

### **Test 2: Create Payment Intent**

Test with curl:

```bash
# First, login to get token
curl -X POST http://localhost:3000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'

# Then create payment intent (replace YOUR_TOKEN)
curl -X POST http://localhost:3000/api/payments/create-intent \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"amount":199.98,"currency":"usd"}'
```

**Success Response:**
```json
{
  "success": true,
  "data": {
    "clientSecret": "pi_1Abc2Def3Ghi_secret_XYZ",
    "paymentIntentId": "pi_1Abc2Def3Ghi",
    "mock": false
  }
}
```

Note: `"mock": false` means you're using real Stripe!

---

### **Test 3: Run Payment Tests**

```bash
cd api
node test-payment-flow.js
```

All tests should pass with real Stripe API.

---

## 💳 Step 8: Test with Real Stripe Test Cards

Stripe provides special test card numbers:

### **Successful Payments**

| Card Number | Description |
|-------------|-------------|
| `4242 4242 4242 4242` | Visa (success) |
| `4000 0025 0000 3155` | Visa (3D Secure) |
| `5555 5555 5555 4444` | Mastercard |
| `3782 8224 6310 005` | American Express |
| `6011 1111 1111 1117` | Discover |

**Test Details:**
- **Expiry:** Any future date (e.g., 12/30)
- **CVC:** Any 3 digits (e.g., 123)
- **ZIP:** Any valid ZIP (e.g., 12345)

---

### **Failed Payments (Testing)**

| Card Number | Expected Result |
|-------------|----------------|
| `4000 0000 0000 0002` | Card declined |
| `4000 0000 0000 9995` | Insufficient funds |
| `4000 0000 0000 9987` | Expired card |
| `4000 0000 0000 9979` | Incorrect CVC |
| `4000 0000 0000 9961` | Processing error |

---

### **3D Secure Authentication**

| Card Number | Behavior |
|-------------|----------|
| `4000 0025 0000 3155` | Requires authentication |
| `4000 0025 0000 3163` | Authentication fails |
| `4000 0025 0000 3171` | Authentication exempt |

---

## 🔐 Security Best Practices

### ✅ **DO:**
- Store keys in `.env` files
- Add `.env` to `.gitignore`
- Use different keys for dev/staging/production
- Rotate keys periodically
- Use environment variables in deployment
- Monitor Stripe dashboard for suspicious activity

### ❌ **DON'T:**
- Commit `.env` to Git
- Share keys in plain text
- Use live keys in development
- Expose secret keys in frontend code
- Send keys via email/chat unencrypted
- Store keys in database

---

## 📁 Update .gitignore

Ensure your `.gitignore` includes:

```env
# Environment variables
.env
.env.local
.env.production

# Stripe keys (backup files)
*.env.bak
```

Check current `.gitignore`:

```bash
cd api
cat .gitignore
```

---

## 🚨 Troubleshooting

### **Issue: Still Using Mock Mode**

**Symptoms:**
- Server logs show: `⚠️ Using MOCK Stripe service`
- Payment intent response: `"mock": true`

**Solution:**
1. Check `.env` file has real keys (not placeholders)
2. Keys must not contain "your_" in them
3. Restart the server: `npm start`
4. Verify key length > 20 characters

---

### **Issue: Invalid API Key Error**

**Error Message:**
```
Invalid API Key provided: sk_test_...
```

**Solution:**
1. Verify key starts with `sk_test_` (not `pk_test_`)
2. Check for extra spaces or characters
3. Ensure you're using test keys (not live keys)
4. Regenerate keys from Stripe Dashboard if needed

---

### **Issue: CORS Error**

**Error Message:**
```
Access to fetch blocked by CORS policy
```

**Solution:**
Update `CORS_ORIGIN` in `.env`:

```env
# For development
CORS_ORIGIN=http://localhost:3000

# For production
CORS_ORIGIN=https://yourdomain.com

# For multiple origins (comma-separated)
CORS_ORIGIN=http://localhost:3000,https://yourdomain.com
```

---

### **Issue: Webhook Signature Verification Failed**

**Error Message:**
```
Invalid webhook signature
```

**Solution:**
1. Verify `STRIPE_WEBHOOK_SECRET` is correct
2. Check you're using the **Signing secret** (whsec_...), not API key
3. Ensure raw body is being passed (not parsed JSON)
4. Check webhook endpoint is configured in Stripe Dashboard

---

## 📊 Monitoring & Testing

### **Stripe Dashboard Features**

1. **View All Test Transactions:**
   - Go to: **Payments** in dashboard
   - Toggle to "Test Mode"
   - See all test payment attempts

2. **View Logs:**
   - Go to: **Developers → Logs**
   - See all API requests
   - Debug errors with detailed logs

3. **Webhook Events:**
   - Go to: **Developers → Webhooks**
   - Click your endpoint
   - View recent webhook deliveries
   - Retry failed webhooks

---

## 🎯 Next Steps After Configuration

### **1. Test Complete Payment Flow**

```bash
cd api
node test-payment-flow.js
```

### **2. Test with Frontend**

If you have a frontend checkout page:
- Use test card: `4242 4242 4242 4242`
- Complete checkout
- Verify order created in database
- Check Stripe Dashboard for payment

### **3. Set Up Webhooks (Optional)**

For production, set up webhook endpoint:

```bash
# Install Stripe CLI
brew install stripe/stripe-cli/stripe

# Login to Stripe CLI
stripe login

# Forward webhooks to localhost
stripe listen --forward-to localhost:3000/api/payments/webhook
```

### **4. Test Refund Flow**

```bash
curl -X POST http://localhost:3000/api/payments/refund \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -d '{"order_id":1,"amount":50.00}'
```

---

## 📝 Configuration Checklist

- [ ] Stripe account created
- [ ] Test Mode enabled in dashboard
- [ ] Secret Key copied (`sk_test_...`)
- [ ] Publishable Key copied (`pk_test_...`)
- [ ] Webhook Secret copied (optional) (`whsec_...`)
- [ ] `.env` file updated with real keys
- [ ] Server restarted
- [ ] Verified using real Stripe (not mock)
- [ ] Test payment successful with `4242 4242 4242 4242`
- [ ] Failed payment tested with `4000 0000 0000 0002`
- [ ] `.env` added to `.gitignore`
- [ ] No keys committed to Git

---

## 🏁 Going Live (Production)

When ready for production:

### **1. Complete Stripe Activation**
- Provide business details
- Add bank account for payouts
- Verify identity
- Complete compliance requirements

### **2. Switch to Live Keys**
```env
STRIPE_SECRET_KEY=sk_live_YOUR_LIVE_KEY
STRIPE_PUBLISHABLE_KEY=pk_live_YOUR_LIVE_KEY
STRIPE_WEBHOOK_SECRET=whsec_YOUR_LIVE_WEBHOOK
```

### **3. Update Environment**
```env
NODE_ENV=production
CORS_ORIGIN=https://yourdomain.com
```

### **4. Deploy to Production**
- Set environment variables on hosting platform
- Use HTTPS
- Configure production webhook URL
- Enable Stripe email notifications

### **5. Test with Real Cards**
- Use actual credit cards (small amounts first)
- Verify payments appear in Stripe Dashboard
- Check webhook deliveries
- Test refund flow

---

## 📞 Support Resources

- **Stripe Documentation:** https://stripe.com/docs
- **API Reference:** https://stripe.com/docs/api
- **Testing Guide:** https://stripe.com/docs/testing
- **Support:** https://support.stripe.com
- **Community:** https://stackoverflow.com/questions/tagged/stripe

---

## 🔑 Key Locations in Stripe Dashboard

| Resource | URL |
|----------|-----|
| Dashboard | https://dashboard.stripe.com |
| API Keys | https://dashboard.stripe.com/apikeys |
| Webhooks | https://dashboard.stripe.com/webhooks |
| Payments | https://dashboard.stripe.com/payments |
| Logs | https://dashboard.stripe.com/logs |
| Test Cards | https://stripe.com/docs/testing |

---

**Ready to configure?** Follow the steps above and you'll have real Stripe integration working in minutes! 🚀
