# 🔑 Stripe Key Setup - Quick Reference

## 📍 Where to Find Your Keys

**Stripe Dashboard:** https://dashboard.stripe.com/apikeys

1. Log in to Stripe
2. Click **"Developers"** (🔨) in left sidebar
3. Select **"API keys"**
4. Make sure **"Test Mode"** is enabled (blue toggle)

---

## 🔑 Key Types

| Key Type | Format | Where to Use | Security |
|----------|--------|--------------|----------|
| **Secret Key** | `sk_test_...` | Backend (.env file) | 🔒 **NEVER SHARE** |
| **Publishable Key** | `pk_test_...` | Frontend (HTML/JS) | ✅ Safe to expose |
| **Webhook Secret** | `whsec_...` | Backend (.env file) | 🔒 Keep secure |

---

## ⚡ Quick Setup (3 Steps)

### **Step 1: Copy Keys from Stripe**

```
Secret Key:      sk_test_XXXXXXXXXXXXXXXXXXXXXXXX
Publishable Key: pk_test_XXXXXXXXXXXXXXXXXXXXXXXX
Webhook Secret:  whsec_XXXXXXXXXXXXXXXXXXXXXXXX (optional)
```

### **Step 2: Update .env File**

Open: `/Applications/XAMPP/xamppfiles/htdocs/commerce/api/.env`

Replace these lines:
```env
STRIPE_SECRET_KEY=sk_test_your_secret_key_here
STRIPE_PUBLISHABLE_KEY=pk_test_your_publishable_key_here
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret_here
```

With your actual keys:
```env
STRIPE_SECRET_KEY=sk_test_YOUR_ACTUAL_KEY
STRIPE_PUBLISHABLE_KEY=pk_test_YOUR_ACTUAL_KEY
STRIPE_WEBHOOK_SECRET=whsec_YOUR_ACTUAL_SECRET
```

### **Step 3: Restart Server**

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/commerce/api
npm start
```

Look for: `✅ Using REAL Stripe API`

---

## 🎯 Interactive Setup (Easier!)

Run the setup script:

```bash
cd api
node setup-stripe-keys.js
```

The script will:
- ✅ Prompt for each key
- ✅ Validate formats
- ✅ Backup current config
- ✅ Update .env automatically
- ✅ Test the connection

---

## 💳 Test Cards

### **Success**
```
Card:     4242 4242 4242 4242
Expiry:   12/30
CVC:      123
ZIP:      12345
```

### **Declined**
```
Card:     4000 0000 0000 0002
Expiry:   12/30
CVC:      123
```

### **3D Secure**
```
Card:     4000 0025 0000 3155
Expiry:   12/30
CVC:      123
```

---

## ✅ Verify It Works

### **Test 1: Check Server Logs**

```bash
npm start
```

Should see:
```
✅ Using REAL Stripe API
```

NOT:
```
⚠️  Using MOCK Stripe service (test mode)
```

---

### **Test 2: Create Payment Intent**

```bash
# Login first
curl -X POST http://localhost:3000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'

# Create payment intent (replace YOUR_TOKEN)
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
    "paymentIntentId": "pi_1Abc2Def3Ghi",
    "mock": false
  }
}
```

Note: `"mock": false` means real Stripe!

---

### **Test 3: Run Full Test Suite**

```bash
cd api
node test-payment-flow.js
```

---

## 🚨 Troubleshooting

### **Still Using Mock Mode?**

**Problem:** Server shows `⚠️ Using MOCK Stripe service`

**Solution:**
1. Check keys don't contain "your_"
2. Keys must be > 20 characters
3. Restart server after updating .env
4. Check for typos in .env file

---

### **Invalid API Key Error?**

**Problem:** `Invalid API Key provided: sk_test_...`

**Solution:**
1. Verify key starts with `sk_test_`
2. No extra spaces or characters
3. Using test keys (not live keys)
4. Regenerate from Stripe Dashboard

---

### **How to Regenerate Keys**

1. Go to: https://dashboard.stripe.com/apikeys
2. Click **"Roll key"** next to the key
3. Copy new key
4. Update .env file
5. Restart server

⚠️ **Warning:** Old keys will stop working immediately!

---

## 🔐 Security Checklist

- [ ] `.env` file in `.gitignore`
- [ ] No keys committed to Git
- [ ] Secret Key not in frontend code
- [ ] Using Test Mode keys for development
- [ ] Keys stored securely (not in plain text emails)
- [ ] Different keys for dev/staging/production

---

## 📚 Documentation

| Document | Location |
|----------|----------|
| **Full Setup Guide** | `STRIPE_KEY_SETUP_GUIDE.md` |
| **Setup Script** | `api/setup-stripe-keys.js` |
| **Environment Template** | `api/.env.example` |
| **Testing Guide** | `PAYMENT_TESTING_GUIDE.md` |
| **Test Results** | `PAYMENT_FLOW_TEST_RESULTS.md` |

---

## 🔗 Useful Links

- **Stripe Dashboard:** https://dashboard.stripe.com
- **API Keys:** https://dashboard.stripe.com/apikeys
- **Webhooks:** https://dashboard.stripe.com/webhooks
- **Test Cards:** https://stripe.com/docs/testing
- **API Docs:** https://stripe.com/docs/api

---

## 🎯 Next Steps

1. ✅ Get Stripe keys from dashboard
2. ✅ Run: `node setup-stripe-keys.js`
3. ✅ Restart server: `npm start`
4. ✅ Test: `node test-payment-flow.js`
5. ✅ Verify: Check for `"mock": false` in responses
6. ✅ Test checkout with card `4242 4242 4242 4242`

---

**Need Help?** See `STRIPE_KEY_SETUP_GUIDE.md` for detailed instructions.
