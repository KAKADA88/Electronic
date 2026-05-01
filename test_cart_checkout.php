<?php
/**
 * Test Script for Cart and Checkout
 * This script will:
 * 1. Create a test customer account
 * 2. Add sample products to the database
 * 3. Test adding items to cart
 * 4. Test viewing cart
 * 5. Test checkout process
 */

// Ensure we load our auth.php first, before PHP's include_path can find the system one
require_once __DIR__ . '/backend/auth.php';
require_once __DIR__ . '/backend/config.php';
require_once __DIR__ . '/backend/cart.php';
require_once __DIR__ . '/backend/orders.php';

echo "=== Cart and Checkout Test ===\n\n";

// Step 1: Create test customer
echo "Step 1: Creating test customer...\n";
$test_email = 'testcustomer@example.com';
$test_password = 'test123456';

// Check if user already exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$test_email]);
$existing_user = $stmt->fetch();

if ($existing_user) {
    $user_id = $existing_user['id'];
    echo "✓ Test customer already exists (ID: $user_id)\n";
} else {
    $result = register('Test Customer', $test_email, $test_password, 'customer');
    if ($result['success']) {
        // Get user ID
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$test_email]);
        $user = $stmt->fetch();
        $user_id = $user['id'];
        echo "✓ Test customer created (ID: $user_id)\n";
    } else {
        die("✗ Failed to create test customer: " . $result['message'] . "\n");
    }
}

// Step 2: Check/Add sample products
echo "\nStep 2: Checking sample products...\n";
$stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
$product_count = $stmt->fetch()['count'];

if ($product_count == 0) {
    echo "Adding sample products...\n";
    
    // Insert categories first
    $categories = [
        ['Smartphones'],
        ['Laptops'],
        ['Audio']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    foreach ($categories as $cat) {
        $stmt->execute($cat);
    }
    echo "✓ Categories added\n";
    
    // Insert sample products
    $products = [
        ['iPhone 15 Pro', 1199.99, 'Latest Apple iPhone with A17 Pro chip', 15, 1],
        ['Samsung Galaxy S24', 999.99, 'Premium Android smartphone', 20, 1],
        ['MacBook Pro 16"', 2499.99, 'Professional laptop with M3 chip', 10, 2],
        ['Sony WH-1000XM5', 399.99, 'Premium noise-canceling headphones', 35, 3],
        ['AirPods Pro', 249.99, 'Apple wireless earbuds', 50, 3]
    ];
    
    $stmt = $pdo->prepare("INSERT INTO products (name, price, description, stock, category_id) VALUES (?, ?, ?, ?, ?)");
    foreach ($products as $product) {
        $stmt->execute($product);
    }
    echo "✓ Sample products added\n";
} else {
    echo "✓ Products already exist ($product_count products)\n";
}

// Get available products
$stmt = $pdo->query("SELECT id, name, price, stock FROM products LIMIT 5");
$available_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "\nAvailable products:\n";
foreach ($available_products as $product) {
    echo "  - ID: {$product['id']}, Name: {$product['name']}, Price: \${$product['price']}, Stock: {$product['stock']}\n";
}

// Step 3: Simulate login
echo "\nStep 3: Simulating user login...\n";
$_SESSION['user_id'] = $user_id;
$_SESSION['user_name'] = 'Test Customer';
$_SESSION['user_email'] = $test_email;
$_SESSION['role'] = 'customer';
echo "✓ User logged in (Session user_id: " . getCurrentUser() . ")\n";

// Step 4: Test adding items to cart
echo "\nStep 4: Testing add to cart...\n";
$test_product_id = $available_products[0]['id'];
$quantity = 2;

$result = addToCart($user_id, $test_product_id, $quantity);
if ($result) {
    echo "✓ Added $quantity x Product ID $test_product_id to cart\n";
} else {
    echo "✗ Failed to add item to cart\n";
}

// Add another product
if (count($available_products) > 1) {
    $test_product_id_2 = $available_products[1]['id'];
    $quantity_2 = 1;
    $result = addToCart($user_id, $test_product_id_2, $quantity_2);
    if ($result) {
        echo "✓ Added $quantity_2 x Product ID $test_product_id_2 to cart\n";
    } else {
        echo "✗ Failed to add second item to cart\n";
    }
}

// Step 5: Test viewing cart items
echo "\nStep 5: Testing get cart items...\n";
$cart_items = getCartItems($user_id);
if (!empty($cart_items)) {
    echo "✓ Cart items retrieved (" . count($cart_items) . " items)\n";
    foreach ($cart_items as $item) {
        echo "  - Product: {$item['name']}, Price: \${$item['price']}, Quantity: {$item['quantity']}, Subtotal: \$" . ($item['price'] * $item['quantity']) . "\n";
    }
} else {
    echo "✗ Cart is empty\n";
}

// Step 6: Test cart total
echo "\nStep 6: Testing cart total...\n";
$total = getCartTotal($user_id);
echo "✓ Cart Total: \$$total\n";

// Step 7: Test checkout (create order)
echo "\nStep 7: Testing checkout...\n";
if (!empty($cart_items)) {
    $order_id = createOrder($user_id, $cart_items);
    if ($order_id) {
        echo "✓ Order created successfully (Order ID: $order_id)\n";
        
        // Verify order was created
        $order = getOrder($order_id);
        if ($order) {
            echo "✓ Order details:\n";
            echo "  - Order ID: {$order['id']}\n";
            echo "  - Total Price: \${$order['total_price']}\n";
            echo "  - Status: {$order['status']}\n";
            echo "  - Created: {$order['created_at']}\n";
        }
        
        // Get order items
        $order_items = getOrderDetails($order_id);
        if (!empty($order_items)) {
            echo "✓ Order items:\n";
            foreach ($order_items as $oi) {
                echo "  - Product: {$oi['name']}, Quantity: {$oi['quantity']}, Price: \${$oi['price']}\n";
            }
        }
        
        // Verify cart was cleared
        $cart_after = getCartItems($user_id);
        if (empty($cart_after)) {
            echo "✓ Cart cleared after checkout\n";
        } else {
            echo "✗ Cart was not cleared after checkout\n";
        }
    } else {
        echo "✗ Order creation failed\n";
    }
} else {
    echo "✗ Cannot test checkout - cart is empty\n";
}

// Step 8: Cleanup (optional)
echo "\nStep 8: Cleanup test data...\n";
echo "Test complete! You can now:\n";
echo "  - Visit http://localhost/commerce/frontend/login.php\n";
echo "  - Login with: $test_email / $test_password\n";
echo "  - Browse products and test cart/checkout through the web interface\n";
echo "\n=== Test Complete ===\n";
