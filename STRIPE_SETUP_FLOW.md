# 🎯 Stripe Integration Flow

## Configuration Flow

```
┌─────────────────────────────────────────────────────────────┐
│  Step 1: Get Stripe Account                                  │
│  ─────────────────────────────────────────                   │
│  • Sign up at stripe.com                                     │
│  • Verify email                                              │
│  • Log in to Dashboard                                       │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│  Step 2: Enable Test Mode                                    │
│  ─────────────────────────────────                           │
│  • Toggle "Test Mode" ON (blue background)                   │
│  • This ensures no real money is used                        │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│  Step 3: Copy API Keys                                       │
│  ─────────────────────────────────                           │
│  • Secret Key:      sk_test_XXXXXXXX...  (Reveal & Copy)     │
│  • Publishable Key: pk_test_XXXXXXXX...  (Copy)              │
│  • Webhook Secret:  whsec_XXXXXXXX...  (Create webhook)      │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│  Step 4: Configure Application                               │
│  ─────────────────────────────────                           │
│  Option A: Manual                                            │
│  • Edit api/.env file                                        │
│  • Replace placeholder keys with real keys                   │
│                                                              │
│  Option B: Interactive Script (Recommended)                  │
│  • Run: node setup-stripe-keys.js                            │
│  • Follow prompts                                            │
│  • Automatic validation & backup                             │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│  Step 5: Restart Server                                      │
│  ─────────────────────────────────                           │
│  • Stop current server (Ctrl+C)                              │
│  • Run: npm start                                            │
│  • Look for: "✅ Using REAL Stripe API"                      │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│  Step 6: Test Integration                                    │
│  ─────────────────────────────────                           │
│  • Run: node test-payment-flow.js                            │
│  • Use test card: 4242 4242 4242 4242                        │
│  • Verify "mock": false in response                          │
└─────────────────────────────────────────────────────────────┘
```

---

## Key Detection Logic

```
┌──────────────────────────────────────────────────────────┐
│              Is This Mock or Real Stripe?                 │
└──────────────────────────────────────────────────────────┘

Check STRIPE_SECRET_KEY in .env:
│
├─ Contains "your_" OR length < 20
│  └─> ⚠️  MOCK MODE (Simulated payments)
│       • No real Stripe API calls
│       • Perfect for development
│       • Test with mock payment IDs
│
└─ Valid key format (sk_test_XXX...)
   └─> ✅ REAL STRIPE MODE
        • Real API calls to Stripe
        • Test mode (no real money)
        • Use test card numbers
```

---

## Payment Flow Comparison

### **Mock Mode Flow**
```
User Checkout
    │
    ├─> Create Payment Intent (Mock)
    │   └─> Generate fake ID: pi_test_123456
    │
    ├─> Confirm Payment (Mock)
    │   └─> Simulate success/failure
    │
    └─> Create Order in Database
        └─> Order created (no real payment)
```

### **Real Stripe Mode Flow**
```
User Checkout
    │
    ├─> Create Payment Intent (Stripe API)
    │   └─> Real intent ID: pi_1Abc2Def3Ghi
    │
    ├─> Stripe Payment Form (Frontend)
    │   └─> User enters card details
    │
    ├─> Stripe Processes Payment
    │   └─> Charge card (test mode = no real money)
    │
    ├─> Confirm Payment (Backend)
    │   └─> Verify with Stripe API
    │
    └─> Create Order in Database
        └─> Order created (verified payment)
```

---

## Environment Setup Flow

```
┌─────────────────────┐
│  .env.example       │
│  (Template File)    │
│                     │
│  ✓ Safe to commit   │
│  ✓ Has placeholders │
└──────────┬──────────┘
           │ Copy
           ▼
┌─────────────────────┐
│  .env               │
│  (Actual Config)    │
│                     │
│  ✗ NEVER commit     │
│  ✗ Has real keys    │
│  ✓ Added to .gitignore │
└─────────────────────┘
```

---

## Security Flow

```
┌────────────────────────────────────────────────────────┐
│                 Where to Use Each Key                   │
└────────────────────────────────────────────────────────┘

Secret Key (sk_test_...)
│
├─> ✅ Backend code (Node.js)
├─> ✅ .env file
├─> ✅ Server environment variables
│
└─> ❌ Frontend JavaScript
    ❌ HTML files
    ❌ Mobile apps
    ❌ Public repositories

Publishable Key (pk_test_...)
│
├─> ✅ Frontend JavaScript
├─> ✅ HTML files
├─> ✅ Mobile apps
├─> ✅ Safe to expose
│
└─> ❌ Cannot process payments
    ❌ Cannot access Stripe data

Webhook Secret (whsec_...)
│
├─> ✅ Backend webhook handler
├─> ✅ .env file
│
└─> ❌ Frontend code
    ❌ Public exposure
```

---

## Test vs Live Mode

```
┌────────────────────────────────────────────────────────┐
│              Test Mode (Development)                    │
└────────────────────────────────────────────────────────┘

Toggle: "Test Mode" ON (Blue background)
Keys:   sk_test_..., pk_test_...
Money:  Fake (test transactions only)
Cards:  Test card numbers (4242 4242 4242 4242)
Risk:   ✅ No risk
Use:    Development, Testing, Staging



┌────────────────────────────────────────────────────────┐
│              Live Mode (Production)                     │
└────────────────────────────────────────────────────────┘

Toggle: "Live Mode" ON (Green background)
Keys:   sk_live_..., pk_live_...
Money:  REAL (actual charges!)
Cards:  Real credit cards
Risk:   ⚠️ Real money at stake
Use:    Production only
Reqs:   • Account verified
        • Bank account added
        • Identity confirmed
```

---

## Error Handling Flow

```
Payment Attempt
    │
    ├─> Valid Card (4242...)
    │   └─> Stripe: Success
    │       └─> Create order
    │           └─> Show confirmation ✅
    │
    ├─> Declined Card (4000...0002)
    │   └─> Stripe: Declined
    │       └─> Show error message ❌
    │           └─> Ask for different card
    │
    ├─> 3D Secure Required (4000...3155)
    │   └─> Stripe: Requires authentication
    │       └─> Show 3D Secure form
    │           └─> User authenticates
    │               └─> Payment succeeds ✅
    │
    └─> Network Error
        └─> Stripe: Timeout
            └─> Show error ❌
                └─> Retry option
```

---

## Quick Decision Tree

```
Do you have Stripe keys?
│
├─ NO
│  └─> Use Mock Mode (current setup)
│      • No configuration needed
│      • Tests work with simulated payments
│      • Good for initial development
│
└─ YES
   │
   ├─ Test Keys (sk_test_...)
   │  └─> Configure .env with test keys
   │      • Safe for development
   │      • No real money
   │      • Recommended for testing
   │
   └─ Live Keys (sk_live_...)
      └─> ⚠️ Use only in production!
          • Real money transactions
          • Requires verified account
          • Wait until ready to go live
```

---

## Files & Their Purpose

```
/api/.env                    → Actual configuration (has real keys)
/api/.env.example            → Template (safe to share)
/api/.env.backup             → Backup (created by setup script)
/api/setup-stripe-keys.js    → Interactive setup tool
/api/src/services/paymentService.js        → Real Stripe service
/api/src/services/paymentService.mock.js   → Mock Stripe service
/api/src/controllers/paymentController.js  → Auto-selects mock or real
```

---

**Choose your setup method and follow the flow!** 🚀
