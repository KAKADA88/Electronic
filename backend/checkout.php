<?php
require_once __DIR__ . '/orders.php';
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/auth.php';

if (!isLoggedIn()) {
    header('Location: ../frontend/login.php');
    exit;
}

$user_id = getCurrentUser();
$cart_items = getCartItems($user_id);
$shipping_address = $_POST['address'] ?? '';
$payment_method = $_POST['payment_method'] ?? 'cod';
$selected_bank = $_POST['selected_bank'] ?? '';
$notes = $_POST['notes'] ?? '';

// Format payment method if bank transfer is selected
if ($payment_method === 'bank_transfer' && !empty($selected_bank)) {
    $payment_method = "Bank Transfer ($selected_bank)";
}

if (empty($cart_items)) {
    header('Location: ../frontend/cart.php');
    exit;
}

$order_id = createOrder($user_id, $cart_items, $shipping_address, $payment_method, $notes);

if ($order_id) {
    clearCart($user_id);
    header('Location: ../frontend/order_confirmation.php?id=' . $order_id);
} else {
    echo "Order failed.";
}
?>