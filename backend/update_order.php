<?php
require_once 'orders.php';
require_once __DIR__ . '/auth.php';

if (!isAdmin()) {
    header('Location: ../frontend/login.php');
    exit;
}

$order_id = $_POST['order_id'];
$status = $_POST['status'];

if (updateOrderStatus($order_id, $status)) {
    header('Location: ../frontend/admin/orders.php');
} else {
    echo "Failed to update order.";
}
?>