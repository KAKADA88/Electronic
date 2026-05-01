const axios = require('axios');

// Configuration
const API_URL = 'http://localhost:3000/api';
let authToken = '';
let adminToken = '';

// Color codes for console output
const colors = {
  reset: '\x1b[0m',
  green: '\x1b[32m',
  red: '\x1b[31m',
  yellow: '\x1b[33m',
  blue: '\x1b[34m',
  cyan: '\x1b[36m'
};

function log(color, message) {
  console.log(`${color}${message}${colors.reset}`);
}

function section(title) {
  console.log('\n' + '='.repeat(60));
  log(colors.cyan, title);
  console.log('='.repeat(60));
}

// Helper to make authenticated requests
const api = {
  post: (url, data, token) => axios.post(`${API_URL}${url}`, data, {
    headers: { 
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    }
  }),
  get: (url, token) => axios.get(`${API_URL}${url}`, {
    headers: { 
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    }
  })
};

// Test 1: User Registration
async function testRegistration() {
  section('TEST 1: User Registration');
  
  try {
    const timestamp = Date.now();
    const response = await axios.post(`${API_URL}/auth/register`, {
      name: 'Test User',
      email: `test${timestamp}@example.com`,
      password: 'password123',
      phone: '+1234567890'
    });

    log(colors.green, '✓ Registration successful');
    log(colors.blue, `  User: ${response.data.data.user.email}`);
    log(colors.blue, `  Token: ${response.data.data.token.substring(0, 20)}...`);
    
    authToken = response.data.data.token;
    return true;
  } catch (error) {
    log(colors.red, '✗ Registration failed');
    log(colors.red, `  Error: ${error.response?.data?.error || error.message}`);
    return false;
  }
}

// Test 2: User Login
async function testLogin() {
  section('TEST 2: User Login');
  
  try {
    const response = await axios.post(`${API_URL}/auth/login`, {
      email: 'test@example.com',
      password: 'password123'
    });

    log(colors.green, '✓ Login successful');
    log(colors.blue, `  User: ${response.data.data.user.email}`);
    log(colors.blue, `  Role: ${response.data.data.user.role}`);
    
    authToken = response.data.data.token;
    
    // Check if user is admin
    if (response.data.data.user.role === 'admin') {
      adminToken = response.data.data.token;
    }
    
    return true;
  } catch (error) {
    log(colors.red, '✗ Login failed');
    log(colors.red, `  Error: ${error.response?.data?.error || error.message}`);
    log(colors.yellow, '  Note: You may need to register first or use existing credentials');
    return false;
  }
}

// Test 3: Add Product to Cart
async function testAddToCart() {
  section('TEST 3: Add Product to Cart');
  
  try {
    // First, get available products
    const productsResponse = await axios.get(`${API_URL}/products`);
    const products = productsResponse.data.data.products;
    
    if (products.length === 0) {
      log(colors.yellow, '⚠ No products available. Adding sample product...');
      
      // Create a sample product (if admin)
      if (!adminToken) {
        log(colors.yellow, '  Note: Need admin token to create products');
        return false;
      }
      
      const productResponse = await api.post('/admin/products', {
        name: 'Test Product',
        description: 'A test product for payment testing',
        price: 99.99,
        stock: 10,
        category_id: 1
      }, adminToken);
      
      var productId = productResponse.data.data.product.id;
    } else {
      var productId = products[0].id;
      log(colors.blue, `  Using product: ${products[0].name} ($${products[0].price})`);
    }

    // Add to cart
    const cartResponse = await api.post('/cart', {
      product_id: productId,
      quantity: 2
    }, authToken);

    log(colors.green, '✓ Product added to cart');
    
    // Fetch cart to get details
    const cartDetails = await api.get('/cart', authToken);
    log(colors.blue, `  Cart items: ${cartDetails.data.data.itemCount}`);
    log(colors.blue, `  Cart subtotal: $${cartDetails.data.data.subtotal}`);
    
    return true;
  } catch (error) {
    log(colors.red, '✗ Failed to add product to cart');
    log(colors.red, `  Error: ${error.response?.data?.error || error.message}`);
    return false;
  }
}

// Test 4: Get Payment Methods
async function testGetPaymentMethods() {
  section('TEST 4: Get Payment Methods');
  
  try {
    const response = await axios.get(`${API_URL}/payments/methods`);
    
    log(colors.green, '✓ Payment methods retrieved');
    response.data.data.forEach(method => {
      log(colors.blue, `  • ${method.name} - ${method.description}`);
    });
    
    return true;
  } catch (error) {
    log(colors.red, '✗ Failed to get payment methods');
    log(colors.red, `  Error: ${error.response?.data?.error || error.message}`);
    return false;
  }
}

// Test 5: Create Payment Intent
async function testCreatePaymentIntent() {
  section('TEST 5: Create Payment Intent');
  
  try {
    const response = await api.post('/payments/create-intent', {
      amount: 199.98,
      currency: 'usd'
    }, authToken);

    log(colors.green, '✓ Payment intent created');
    log(colors.blue, `  Payment Intent ID: ${response.data.data.paymentIntentId}`);
    log(colors.blue, `  Client Secret: ${response.data.data.clientSecret.substring(0, 30)}...`);
    log(colors.blue, `  Mock Mode: ${response.data.data.mock ? 'Yes' : 'No'}`);
    
    return response.data.data.paymentIntentId;
  } catch (error) {
    log(colors.red, '✗ Failed to create payment intent');
    log(colors.red, `  Error: ${error.response?.data?.error || error.message}`);
    return null;
  }
}

// Test 6: Get Payment Status
async function testGetPaymentStatus(paymentIntentId) {
  section('TEST 6: Get Payment Status');
  
  try {
    const response = await api.get(`/payments/status/${paymentIntentId}`, authToken);
    
    log(colors.green, '✓ Payment status retrieved');
    log(colors.blue, `  Status: ${response.data.data.status}`);
    log(colors.blue, `  Amount: ${response.data.data.amount}`);
    log(colors.blue, `  Currency: ${response.data.data.currency}`);
    
    return true;
  } catch (error) {
    log(colors.red, '✗ Failed to get payment status');
    log(colors.red, `  Error: ${error.response?.data?.error || error.message}`);
    return false;
  }
}

// Test 7: Confirm Payment (Mock - Successful)
async function testConfirmPaymentSuccess(paymentIntentId) {
  section('TEST 7: Confirm Payment (SUCCESS)');
  
  try {
    const response = await api.post('/payments/confirm', {
      payment_intent_id: paymentIntentId,
      shipping_address: '123 Test St, Test City, TC 12345',
      billing_address: '123 Test St, Test City, TC 12345',
      notes: 'Test order - mock payment'
    }, authToken);

    log(colors.green, '✓ Payment confirmed successfully!');
    log(colors.green, '✓ Order created successfully!');
    log(colors.blue, `  Order ID: ${response.data.data.order.id}`);
    log(colors.blue, `  Order Number: ${response.data.data.order.order_number}`);
    log(colors.blue, `  Total: $${response.data.data.order.total_price}`);
    log(colors.blue, `  Payment Status: ${response.data.data.order.payment_status}`);
    log(colors.blue, `  Order Status: ${response.data.data.order.status}`);
    
    return response.data.data.order.id;
  } catch (error) {
    log(colors.red, '✗ Payment confirmation failed');
    log(colors.red, `  Error: ${error.response?.data?.error || error.message}`);
    if (error.response?.data?.details) {
      log(colors.red, `  Details: ${error.response.data.details}`);
    }
    return null;
  }
}

// Test 8: Test Failed Payment Scenarios
async function testFailedPayments() {
  section('TEST 8: Test Failed Payment Scenarios');
  
  // Test with 'fail' in payment intent ID
  log(colors.yellow, '\nTesting payment with FAIL scenario...');
  try {
    await api.post('/payments/confirm', {
      payment_intent_id: 'pi_test_fail_12345',
      shipping_address: '123 Test St',
      billing_address: '123 Test St'
    }, authToken);
    
    log(colors.red, '✗ Should have failed but succeeded');
    return false;
  } catch (error) {
    log(colors.green, '✓ Payment correctly failed (simulated decline)');
    log(colors.blue, `  Error: ${error.response?.data?.error || error.message}`);
  }

  // Test with 'timeout' in payment intent ID
  log(colors.yellow, '\nTesting payment with TIMEOUT scenario...');
  try {
    await api.post('/payments/confirm', {
      payment_intent_id: 'pi_test_timeout_12345',
      shipping_address: '123 Test St',
      billing_address: '123 Test St'
    }, authToken);
    
    log(colors.red, '✗ Should have failed but succeeded');
    return false;
  } catch (error) {
    log(colors.green, '✓ Payment correctly failed (simulated timeout)');
    log(colors.blue, `  Error: ${error.response?.data?.error || error.message}`);
  }

  // Test with 'error' in payment intent ID
  log(colors.yellow, '\nTesting payment with ERROR scenario...');
  try {
    await api.post('/payments/confirm', {
      payment_intent_id: 'pi_test_error_12345',
      shipping_address: '123 Test St',
      billing_address: '123 Test St'
    }, authToken);
    
    log(colors.red, '✗ Should have failed but succeeded');
    return false;
  } catch (error) {
    log(colors.green, '✓ Payment correctly failed (simulated error)');
    log(colors.blue, `  Error: ${error.response?.data?.error || error.message}`);
  }

  return true;
}

// Test 9: Test Refund (Admin Only)
async function testRefund(orderId) {
  section('TEST 9: Process Refund (Admin)');
  
  if (!adminToken) {
    log(colors.yellow, '⚠ Admin token not available. Skipping refund test.');
    log(colors.yellow, '  Note: Login as admin to test refunds');
    return false;
  }

  try {
    const response = await api.post('/payments/refund', {
      order_id: orderId,
      amount: 50.00 // Partial refund
    }, adminToken);

    log(colors.green, '✓ Refund processed successfully');
    log(colors.blue, `  Refund ID: ${response.data.data.id}`);
    log(colors.blue, `  Amount: ${response.data.data.amount / 100} USD`);
    log(colors.blue, `  Status: ${response.data.data.status}`);
    
    return true;
  } catch (error) {
    log(colors.red, '✗ Refund failed');
    log(colors.red, `  Error: ${error.response?.data?.error || error.message}`);
    return false;
  }
}

// Test 10: Empty Cart Validation
async function testEmptyCartValidation() {
  section('TEST 10: Empty Cart Validation');
  
  try {
    await api.post('/payments/confirm', {
      payment_intent_id: 'pi_test_12345',
      shipping_address: '123 Test St',
      billing_address: '123 Test St'
    }, authToken);
    
    log(colors.red, '✗ Should have failed with empty cart');
    return false;
  } catch (error) {
    if (error.response?.data?.error === 'Cart is empty') {
      log(colors.green, '✓ Empty cart validation working correctly');
      log(colors.blue, `  Error: ${error.response.data.error}`);
      return true;
    } else {
      log(colors.yellow, '⚠ Different error received');
      log(colors.blue, `  Error: ${error.response?.data?.error || error.message}`);
      return false;
    }
  }
}

// Main test runner
async function runPaymentTests() {
  console.log('\n');
  log(colors.cyan, '╔═══════════════════════════════════════════════════════════╗');
  log(colors.cyan, '║         PAYMENT FLOW TEST SUITE - MOCK MODE              ║');
  log(colors.cyan, '╚═══════════════════════════════════════════════════════════╝');
  
  const results = {
    passed: 0,
    failed: 0
  };

  // Test registration or login
  let authenticated = await testRegistration();
  if (!authenticated) {
    authenticated = await testLogin();
  }
  
  if (!authenticated) {
    log(colors.red, '\n✗ Cannot proceed without authentication');
    return;
  }
  results.passed++;

  // Add product to cart
  const cartResult = await testAddToCart();
  if (cartResult) results.passed++;
  else results.failed++;

  // Get payment methods
  const methodsResult = await testGetPaymentMethods();
  if (methodsResult) results.passed++;
  else results.failed++;

  // Create payment intent
  const paymentIntentId = await testCreatePaymentIntent();
  if (paymentIntentId) results.passed++;
  else results.failed++;

  // Get payment status
  const statusResult = await testGetPaymentStatus(paymentIntentId);
  if (statusResult) results.passed++;
  else results.failed++;

  // Test failed payment scenarios
  const failedPaymentResult = await testFailedPayments();
  if (failedPaymentResult) results.passed++;
  else results.failed++;

  // Confirm payment (successful)
  // Note: This will clear the cart, so run it after other tests
  const orderId = await testConfirmPaymentSuccess(paymentIntentId);
  if (orderId) results.passed++;
  else results.failed++;

  // Test refund (if we have an order and admin access)
  if (orderId) {
    const refundResult = await testRefund(orderId);
    if (refundResult) results.passed++;
    else results.failed++;
  }

  // Test empty cart validation
  const emptyCartResult = await testEmptyCartValidation();
  if (emptyCartResult) results.passed++;
  else results.failed++;

  // Summary
  section('TEST SUMMARY');
  log(colors.green, `✓ Passed: ${results.passed}`);
  log(colors.red, `✗ Failed: ${results.failed}`);
  log(colors.cyan, `Total: ${results.passed + results.failed}`);
  
  const percentage = Math.round((results.passed / (results.passed + results.failed)) * 100);
  log(colors.yellow, `\nSuccess Rate: ${percentage}%`);
  
  if (results.failed === 0) {
    log(colors.green, '\n🎉 All tests passed! Payment flow is working correctly.');
  } else {
    log(colors.yellow, '\n⚠ Some tests failed. Review the errors above.');
  }
  
  console.log('\n');
}

// Run tests
runPaymentTests().catch(error => {
  log(colors.red, 'Fatal error running tests:');
  log(colors.red, error.message);
  console.error(error);
});
