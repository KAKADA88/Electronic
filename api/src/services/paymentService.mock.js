const Stripe = require('stripe');
require('dotenv').config();

/**
 * Mock Stripe Service for Testing
 * Use this when you don't have real Stripe API keys yet
 */

// Check if we have real Stripe keys
const hasRealKeys = process.env.STRIPE_SECRET_KEY && 
                    !process.env.STRIPE_SECRET_KEY.includes('your_') &&
                    process.env.STRIPE_SECRET_KEY.length > 20;

let stripe;
let testMode = !hasRealKeys;

if (hasRealKeys) {
  stripe = new Stripe(process.env.STRIPE_SECRET_KEY);
  console.log('✅ Using REAL Stripe API');
} else {
  console.log('⚠️  Using MOCK Stripe service (test mode)');
}

/**
 * Create payment intent
 */
exports.createPaymentIntent = async (amount, currency = 'usd', receipt_email = null) => {
  if (testMode) {
    // Mock payment intent
    const mockPaymentIntentId = `pi_test_${Date.now()}`;
    const mockClientSecret = `${mockPaymentIntentId}_secret_mock`;
    
    console.log(`🧪 [MOCK] Creating payment intent: $${amount}`);
    
    return {
      success: true,
      clientSecret: mockClientSecret,
      paymentIntentId: mockPaymentIntentId,
      mock: true
    };
  }

  // Real Stripe API call
  try {
    const paymentIntent = await stripe.paymentIntents.create({
      amount: Math.round(amount * 100),
      currency,
      receipt_email,
      metadata: {
        integration_check: 'accept_a_payment'
      }
    });

    return {
      success: true,
      clientSecret: paymentIntent.client_secret,
      paymentIntentId: paymentIntent.id,
      mock: false
    };
  } catch (error) {
    console.error('Stripe Create Payment Intent Error:', error);
    return {
      success: false,
      error: error.message
    };
  }
};

/**
 * Retrieve payment intent
 */
exports.retrievePaymentIntent = async (paymentIntentId) => {
  if (testMode) {
    console.log(`🧪 [MOCK] Retrieving payment intent: ${paymentIntentId}`);
    
    return {
      success: true,
      data: {
        id: paymentIntentId,
        status: 'succeeded',
        amount: 10000,
        currency: 'usd',
        created: Math.floor(Date.now() / 1000)
      },
      mock: true
    };
  }

  try {
    const paymentIntent = await stripe.paymentIntents.retrieve(paymentIntentId);
    
    return {
      success: true,
      data: paymentIntent,
      mock: false
    };
  } catch (error) {
    return {
      success: false,
      error: error.message
    };
  }
};

/**
 * Confirm payment
 */
exports.confirmPayment = async (paymentIntentId) => {
  if (testMode) {
    console.log(`🧪 [MOCK] Confirming payment: ${paymentIntentId}`);
    
    // Simulate failures for testing
    if (paymentIntentId.includes('fail') || paymentIntentId.includes('declined')) {
      return {
        success: false,
        status: 'failed',
        error: 'Payment declined (test simulation)',
        mock: true
      };
    }
    
    if (paymentIntentId.includes('timeout')) {
      return {
        success: false,
        status: 'timeout',
        error: 'Payment timeout (test simulation)',
        mock: true
      };
    }
    
    if (paymentIntentId.includes('error')) {
      return {
        success: false,
        status: 'error',
        error: 'Payment processing error (test simulation)',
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

  try {
    const paymentIntent = await stripe.paymentIntents.retrieve(paymentIntentId);
    
    if (paymentIntent.status === 'succeeded') {
      return {
        success: true,
        status: 'paid',
        data: paymentIntent
      };
    }

    return {
      success: false,
      status: paymentIntent.status,
      error: 'Payment not completed'
    };
  } catch (error) {
    return {
      success: false,
      error: error.message
    };
  }
};

/**
 * Create refund
 */
exports.createRefund = async (paymentIntentId, amount = null) => {
  if (testMode) {
    console.log(`🧪 [MOCK] Creating refund for: ${paymentIntentId}`);
    
    return {
      success: true,
      data: {
        id: `re_test_${Date.now()}`,
        amount: amount ? Math.round(amount * 100) : 10000,
        status: 'succeeded'
      },
      mock: true
    };
  }

  try {
    const refundParams = {
      payment_intent: paymentIntentId
    };

    if (amount) {
      refundParams.amount = Math.round(amount * 100);
    }

    const refund = await stripe.refunds.create(refundParams);

    return {
      success: true,
      data: refund
    };
  } catch (error) {
    return {
      success: false,
      error: error.message
    };
  }
};

/**
 * Handle webhook
 */
exports.handleWebhook = async (event) => {
  console.log('🧪 [MOCK] Processing webhook:', event.type);
  
  return {
    success: true,
    message: 'Webhook processed (mock)',
    mock: true
  };
};

/**
 * Construct webhook event
 */
exports.constructWebhookEvent = (rawBody, signature, webhookSecret) => {
  if (testMode) {
    console.log('🧪 [MOCK] Constructing webhook event');
    return {
      type: 'payment_intent.succeeded',
      data: {
        object: {
          id: 'pi_mock_test',
          amount: 10000
        }
      }
    };
  }

  try {
    return stripe.webhooks.constructEvent(rawBody, signature, webhookSecret);
  } catch (error) {
    throw new Error('Invalid webhook signature');
  }
};

/**
 * Format amount
 */
exports.formatAmount = (amount) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD'
  }).format(amount);
};

/**
 * Get supported payment methods
 */
exports.getSupportedPaymentMethods = () => {
  return [
    {
      id: 'card',
      name: 'Credit/Debit Card',
      description: 'Visa, Mastercard, Amex',
      icon: '💳',
      enabled: true
    },
    {
      id: 'apple_pay',
      name: 'Apple Pay',
      description: 'Pay with Apple Pay',
      icon: '🍎',
      enabled: true
    },
    {
      id: 'google_pay',
      name: 'Google Pay',
      description: 'Pay with Google Pay',
      icon: '🤖',
      enabled: true
    }
  ];
};

/**
 * Check if using mock mode
 */
exports.isMockMode = () => testMode;

module.exports = exports;
