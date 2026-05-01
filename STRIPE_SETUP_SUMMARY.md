# 💳 Stripe API Keys - Complete Setup Package

## 📦 What You've Received

I've created a complete Stripe integration setup package with everything you need to configure real payment processing.

---

## 📁 Files Created

### **1. Documentation**

| File | Description | Lines |
|------|-------------|-------|
| [STRIPE_KEY_SETUP_GUIDE.md](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/STRIPE_KEY_SETUP_GUIDE.md) | **Comprehensive setup guide** with step-by-step instructions | 525 |
| [STRIPE_SETUP_QUICK_REFERENCE.md](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/STRIPE_SETUP_QUICK_REFERENCE.md) | **Quick reference card** for fast lookup | 249 |
| [STRIPE_SETUP_FLOW.md](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/STRIPE_SETUP_FLOW.md) | **Visual diagrams** showing setup flows | 296 |

### **2. Configuration Files**

| File | Description | Purpose |
|------|-------------|---------|
| [api/.env.example](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/.env.example) | **Environment template** with all configuration options | Safe to share, has placeholders |
| `api/.env` | **Actual configuration** (you update this) | Contains real API keys |

### **3. Setup Tools**

| File | Description | Type |
|------|-------------|------|
| [api/setup-stripe-keys.js](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/setup-stripe-keys.js) | **Interactive setup script** that guides you through configuration | Node.js CLI tool |

---

## 🚀 Quick Start (Choose Your Method)

### **Method 1: Interactive Script (Recommended)**

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/commerce/api
node setup-stripe-keys.js
```

**What it does:**
- ✅ Asks for each key with prompts
- ✅ Validates key formats automatically
- ✅ Creates backup of current .env
- ✅ Updates .env file safely
- ✅ Tests the Stripe connection
- ✅ Shows next steps

---

### **Method 2: Manual Configuration**

1. **Open .env file:**
   ```bash
   open api/.env
   ```

2. **Find these lines:**
   ```env
   STRIPE_SECRET_KEY=sk_test_your_secret_key_here
   STRIPE_PUBLISHABLE_KEY=pk_test_your_publishable_key_here
   STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret_here
   ```

3. **Replace with your real keys:**
   ```env
   STRIPE_SECRET_KEY=sk_test_YOUR_ACTUAL_KEY_HERE
   STRIPE_PUBLISHABLE_KEY=pk_test_YOUR_ACTUAL_KEY_HERE
   STRIPE_WEBHOOK_SECRET=whsec_YOUR_ACTUAL_SECRET_HERE
   ```

4. **Save and restart server**

---

## 📍 Where to Get Stripe Keys

### **Step-by-Step:**

1. **Go to Stripe Dashboard:**
   - URL: https://dashboard.stripe.com/apikeys

2. **Enable Test Mode:**
   - Toggle switch at the top
   - Should show blue background
   - This ensures NO real money is used

3. **Copy Your Keys:**
   - **Secret Key:** Click "Reveal test key" → Copy (starts with `sk_test_`)
   - **Publishable Key:** Click copy (starts with `pk_test_`)
   - **Webhook Secret:** Create webhook endpoint → Copy signing secret (starts with `whsec_`)

### **Visual Guide:**

```
Stripe Dashboard
    │
    ├─> Enable "Test Mode" (toggle at top)
    │
    ├─> Secret Key (sk_test_...)
    │   └─> Click "Reveal test key"
    │       └─> Copy it
    │
    ├─> Publishable Key (pk_test_...)
    │   └─> Click copy icon
    │
    └─> Webhooks (optional)
        └─> Add endpoint
            └─> URL: http://localhost:3000/api/payments/webhook
                └─> Copy signing secret (whsec_...)
```

---

## 💳 Test Card Numbers

Once configured, test with these cards:

### **✅ Successful Payment**
```
Card Number: 4242 4242 4242 4242
Expiry:      12/30 (any future date)
CVC:         123 (any 3 digits)
ZIP:         12345
```

### **❌ Declined Payment**
```
Card Number: 4000 0000 0000 0002
```

### **🔐 3D Secure Authentication**
```
Card Number: 4000 0025 0000 3155
```

**More test cards:** https://stripe.com/docs/testing

---

## ✅ Verification Steps

After configuring your keys, verify the setup:

### **Step 1: Check Server Logs**

```bash
cd api
npm start
```

**Look for:**
```
✅ Using REAL Stripe API
```

**NOT:**
```
⚠️  Using MOCK Stripe service (test mode)
```

---

### **Step 2: Test Payment Intent**

```bash
# Login to get token
curl -X POST http://localhost:3000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'

# Create payment intent (replace YOUR_TOKEN)
curl -X POST http://localhost:3000/api/payments/create-intent \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"amount":199.98,"currency":"usd"}'
```

**Expected Response:**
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

**Key indicator:** `"mock": false` means you're using real Stripe!

---

### **Step 3: Run Full Test Suite**

```bash
cd api
node test-payment-flow.js
```

**Expected:** All tests pass with real Stripe API

---

## 🔐 Security Checklist

Before going live, ensure:

- [ ] `.env` file is in `.gitignore`
- [ ] No API keys committed to Git
- [ ] Secret key not in frontend code
- [ ] Using Test Mode keys for development
- [ ] Keys stored securely
- [ ] Different keys for dev/staging/production

**Check .gitignore:**
```bash
cd api
cat .gitignore | grep ".env"
```

Should show:
```
.env
```

---

## 📊 Mock vs Real Stripe

| Feature | Mock Mode | Real Stripe |
|---------|-----------|-------------|
| **API Calls** | Simulated | Real Stripe API |
| **Test Cards** | Not needed | Required |
| **Payment IDs** | `pi_test_XXX` | `pi_1Abc2Def3Ghi` |
| **Response** | `"mock": true` | `"mock": false` |
| **Money** | Fake | Test (no real charge) |
| **Dashboard** | No transactions | Shows in Stripe |
| **Best For** | Initial dev | Testing & QA |

---

## 🎯 Configuration Detection Logic

The system automatically detects which mode to use:

```javascript
// From paymentController.js
const hasRealKeys = process.env.STRIPE_SECRET_KEY && 
                    !process.env.STRIPE_SECRET_KEY.includes('your_') &&
                    process.env.STRIPE_SECRET_KEY.length > 20;

const paymentService = hasRealKeys 
  ? require('../services/paymentService')        // Real Stripe
  : require('../services/paymentService.mock');  // Mock mode
```

**Conditions for Real Stripe:**
1. ✅ `STRIPE_SECRET_KEY` exists
2. ✅ Does NOT contain "your_"
3. ✅ Length > 20 characters

**Otherwise:** Mock mode is used

---

## 📚 Documentation Guide

### **Start Here:**
1. 📖 [STRIPE_KEY_SETUP_GUIDE.md](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/STRIPE_KEY_SETUP_GUIDE.md)
   - Complete step-by-step instructions
   - Troubleshooting section
   - Security best practices

### **Quick Reference:**
2. 📋 [STRIPE_SETUP_QUICK_REFERENCE.md](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/STRIPE_SETUP_QUICK_REFERENCE.md)
   - Fast lookup for keys
   - Common commands
   - Test cards

### **Visual Learners:**
3. 🎨 [STRIPE_SETUP_FLOW.md](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/STRIPE_SETUP_FLOW.md)
   - Flow diagrams
   - Decision trees
   - Visual comparisons

### **Template:**
4. 📝 [api/.env.example](file:///Applications/XAMPP/xamppfiles/htdocs/commerce/api/.env.example)
   - Configuration template
   - All options documented
   - Safe to share

---

## 🚨 Troubleshooting

### **Problem: Still Using Mock Mode**

**Symptoms:**
- Server shows: `⚠️ Using MOCK Stripe service`
- Response shows: `"mock": true`

**Solutions:**
1. Verify keys don't contain "your_"
2. Check key length > 20 characters
3. Restart server after updating .env
4. Run setup script: `node setup-stripe-keys.js`

---

### **Problem: Invalid API Key Error**

**Error:**
```
Invalid API Key provided: sk_test_...
```

**Solutions:**
1. Verify key starts with `sk_test_` (not `pk_test_`)
2. No extra spaces or newlines
3. Using test keys (not live keys in dev)
4. Regenerate keys from Stripe Dashboard

---

### **Problem: CORS Error**

**Error:**
```
Access to fetch blocked by CORS policy
```

**Solution:**
Update `CORS_ORIGIN` in .env:
```env
CORS_ORIGIN=http://localhost:3000,http://localhost:8080
```

---

## 🎓 Learning Path

### **Beginner:**
1. ✅ Read STRIPE_KEY_SETUP_GUIDE.md
2. ✅ Use interactive setup script
3. ✅ Test with mock mode first
4. ✅ Switch to real Stripe when comfortable

### **Intermediate:**
1. ✅ Configure webhook endpoint
2. ✅ Test all failure scenarios
3. ✅ Set up Stripe CLI for local testing
4. ✅ Monitor logs in Stripe Dashboard

### **Advanced:**
1. ✅ Implement custom webhook handlers
2. ✅ Set up Stripe Connect (marketplace)
3. ✅ Configure Stripe Billing (subscriptions)
4. ✅ Implement 3D Secure 2.0

---

## 📞 Support Resources

| Resource | URL |
|----------|-----|
| **Stripe Documentation** | https://stripe.com/docs |
| **API Reference** | https://stripe.com/docs/api |
| **Testing Guide** | https://stripe.com/docs/testing |
| **Support** | https://support.stripe.com |
| **Community** | https://stackoverflow.com/questions/tagged/stripe |
| **Your Dashboard** | https://dashboard.stripe.com |

---

## 🏁 Next Steps

### **Immediate:**
1. [ ] Get Stripe keys from dashboard
2. [ ] Run `node setup-stripe-keys.js`
3. [ ] Restart server
4. [ ] Test with card `4242 4242 4242 4242`

### **Short-term:**
1. [ ] Test all payment scenarios
2. [ ] Set up webhook endpoint
3. [ ] Test refund flow
4. [ ] Verify Stripe Dashboard shows transactions

### **Long-term:**
1. [ ] Complete Stripe account activation
2. [ ] Switch to Live Mode keys
3. [ ] Deploy to production
4. [ ] Monitor real transactions

---

## 📝 Summary

You now have:

✅ **Complete documentation** (3 guides, 1,070+ lines)  
✅ **Interactive setup tool** (validates & configures automatically)  
✅ **Environment template** (safe to share)  
✅ **Test card numbers** (for all scenarios)  
✅ **Verification steps** (ensure it works)  
✅ **Troubleshooting guides** (solve common issues)  
✅ **Security best practices** (protect your keys)  

**Everything is ready for Stripe integration!** 🎉

---

## 💡 Pro Tips

1. **Start with Test Mode** - No risk, unlimited testing
2. **Use the setup script** - Easier than manual editing
3. **Keep keys secure** - Never commit .env to Git
4. **Test thoroughly** - Use all test card scenarios
5. **Monitor dashboard** - Watch transactions in real-time
6. **Read the logs** - Stripe provides detailed error messages
7. **Backup .env** - Setup script does this automatically

---

**Ready to configure?** Run the setup script now:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/commerce/api
node setup-stripe-keys.js
```

**Happy integrating! 🚀**
