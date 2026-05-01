<?php
require_once 'products.php';
require_once __DIR__ . '/auth.php';

if (!isAdmin()) {
    header('Location: ../frontend/login.php');
    exit;
}

$product_id = $_GET['id'];

if (deleteProduct($product_id)) {
    header('Location: ../frontend/admin/products.php');
} else {
    echo "Failed to delete product.";
}
?>