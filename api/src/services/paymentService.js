const Stripe = require('stripe');
require('dotenv').config();

const stripe = new Stripe(process.env.STRIPE_SECRET_KEY);

/**
 * Payment Service - Stripe Integration
 * Handles all payment-related operations
 */

// @desc    Create payment intent
// @param   {Number} amount - Amount in cents
// @param   {String} currency - Currency code (default: USD)
// @param   {String} receipt_email - Customer email
// @returns {Object} Payment intent object
exports.createPaymentIntent = async (amount, currency = 'usd', receipt_email = null) => {
  try {
    const paymentIntent = await stripe.paymentIntents.create({
      amount: Math.round(amount * 100), // Convert to cents
      currency,
      receipt_email,
      metadata: {
        integration_check: 'accept_a_payment'
      }
    });

    return {
      success: true,
      clientSecret: paymentIntent.client_secret,
      paymentIntentId: paymentIntent.id
    };
  } catch (error) {
    console.error('Stripe Create Payment Intent Error:', error);
    return {
      success: false,
      error: error.message
    };
  }
};

// @desc    Retrieve payment intent
// @param   {String} paymentIntentId
// @returns {Object} Payment intent details
exports.retrievePaymentIntent = async (paymentIntentId) => {
  try {
    const paymentIntent = await stripe.paymentIntents.retrieve(paymentIntentId);
    
    return {
      success: true,
      data: paymentIntent
    };
  } catch (error) {
    return {
      success: false,
      error: error.message
    };
  }
};

// @desc    Confirm payment
// @param   {String} paymentIntentId
// @returns {Object} Confirmation result
exports.confirmPayment = async (paymentIntentId) => {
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

// @desc    Create refund
// @param   {String} paymentIntentId
// @param   {Number} amount - Amount to refund in dollars (optional, full refund if not provided)
// @returns {Object} Refund result
exports.createRefund = async (paymentIntentId, amount = null) => {
  try {
    const refundParams = {
      payment_intent: paymentIntentId
    };

    if (amount) {
      refundParams.amount = Math.round(amount * 100); // Convert to cents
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

// @desc    Handle Stripe webhook
// @param   {Object} event - Webhook event
// @returns {Object} Processing result
exports.handleWebhook = async (event) => {
  try {
    let result = { success: true, message: 'Webhook processed' };

    switch (event.type) {
      case 'payment_intent.succeeded':
        const paymentIntent = event.data.object;
        console.log('💰 PaymentIntent was successful!', paymentIntent.id);
        // TODO: Update order status in database
        result = {
          success: true,
          message: 'Payment succeeded',
          paymentIntentId: paymentIntent.id
        };
        break;

      case 'payment_intent.payment_failed':
        const failedIntent = event.data.object;
        console.log('❌ PaymentIntent failed:', failedIntent.id);
        // TODO: Update order status to failed
        result = {
          success: false,
          message: 'Payment failed',
          paymentIntentId: failedIntent.id,
          error: failedIntent.last_payment_error?.message
        };
        break;

      case 'charge.refunded':
        const charge = event.data.object;
        console.log('💸 Charge was refunded:', charge.id);
        // TODO: Update order status to refunded
        result = {
          success: true,
          message: 'Refund processed',
          chargeId: charge.id
        };
        break;

      default:
        console.log(`Unhandled event type: ${event.type}`);
    }

    return result;
  } catch (error) {
    console.error('Webhook handling error:', error);
    return {
      success: false,
      error: error.message
    };
  }
};

// @desc    Construct webhook event from raw body
// @param   {String} rawBody - Raw request body
// @param   {String} signature - Stripe signature header
// @param   {String} webhookSecret - Webhook secret
// @returns {Object} Stripe event
exports.constructWebhookEvent = (rawBody, signature, webhookSecret) => {
  try {
    return stripe.webhooks.constructEvent(rawBody, signature, webhookSecret);
  } catch (error) {
    throw new Error('Invalid webhook signature');
  }
};

// @desc    Format amount for display
// @param   {Number} amount - Amount in dollars
// @returns {String} Formatted amount
exports.formatAmount = (amount) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD'
  }).format(amount);
};

// @desc    Get supported payment methods
// @returns {Array} List of payment methods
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

module.exports = exports;
