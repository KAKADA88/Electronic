<?php
require_once 'products.php';
require_once __DIR__ . '/auth.php';

if (!isAdmin()) {
    header('Location: ../frontend/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $image);
    }
    
    if (addProduct($name, $price, $description, $image, $stock, $category_id)) {
        header('Location: ../frontend/admin/products.php');
    } else {
        echo "Failed to add product.";
    }
}
?>