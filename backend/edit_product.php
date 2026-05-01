<?php
require_once 'products.php';
require_once __DIR__ . '/auth.php';
require_once 'config.php';

if (!isAdmin()) {
    header('Location: ../frontend/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $description = trim($_POST['description']);
    $stock = intval($_POST['stock']);
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
    
    // Get current product data
    $product = getProduct($id);
    $image = $product['image'] ?? null;
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $uploadDir = UPLOAD_DIR;
        
        // Create upload directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }
        
        // Generate unique filename
        $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($fileExtension, $allowedExtensions)) {
            $fileName = 'product_' . time() . '_' . uniqid() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                // Delete old image if exists
                if ($image && file_exists($uploadDir . $image)) {
                    @unlink($uploadDir . $image);
                }
                $image = $fileName;
            } else {
                echo "Failed to upload image. Please check folder permissions.<br>";
                echo "Upload directory: " . $uploadDir . "<br>";
                echo "Make sure the directory is writable.";
                exit;
            }
        } else {
            echo "Invalid file type. Allowed: JPG, JPEG, PNG, GIF, WebP";
            exit;
        }
    }
    
    // Update product (correct parameter order: id, name, price, description, stock, category_id, image)
    if (updateProduct($id, $name, $price, $description, $stock, $category_id, $image)) {
        header('Location: ../frontend/admin/products.php');
        exit;
    } else {
        echo "Failed to update product. Please try again.";
    }
}
?>