<?php
/**
 * Product Management Functions
 * Electronic Online Shop - Production Ready
 */

require_once 'config.php';

/**
 * Get all products with optional filters
 */
function getProducts($category_id = null, $search = null, $page = 1, $per_page = PRODUCTS_PER_PAGE) {
    global $pdo;
    
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE 1=1";
    $params = [];
    
    if ($category_id) {
        $sql .= " AND p.category_id = ?";
        $params[] = $category_id;
    }
    
    if ($search) {
        $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    // Get total count for pagination
    $countSql = "SELECT COUNT(*) FROM products p WHERE 1=1";
    $countParams = [];
    if ($category_id) {
        $countSql .= " AND p.category_id = ?";
        $countParams[] = $category_id;
    }
    if ($search) {
        $countSql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
        $countParams[] = "%$search%";
        $countParams[] = "%$search%";
    }
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($countParams);
    $total = $countStmt->fetchColumn();
    
    // Add pagination
    $offset = ($page - 1) * $per_page;
    $sql .= " ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
    $params[] = $per_page;
    $params[] = $offset;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return [
        'products' => $products,
        'total' => $total,
        'page' => $page,
        'per_page' => $per_page,
        'total_pages' => ceil($total / $per_page)
    ];
}

/**
 * Get single product by ID
 */
function getProduct($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Get related products (same category)
 */
function getRelatedProducts($category_id, $exclude_id, $limit = 4) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? AND stock > 0 ORDER BY RAND() LIMIT ?");
    $stmt->execute([$category_id, $exclude_id, $limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Add new product
 */
function addProduct($name, $price, $description, $stock, $category_id, $image = null) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO products (name, price, description, image, stock, category_id) VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$name, $price, $description, $image, $stock, $category_id]);
}

/**
 * Update product
 */
function updateProduct($id, $name, $price, $description, $stock, $category_id, $image = null) {
    global $pdo;
    
    if ($image) {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, description = ?, image = ?, stock = ?, category_id = ? WHERE id = ?");
        return $stmt->execute([$name, $price, $description, $image, $stock, $category_id, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, description = ?, stock = ?, category_id = ? WHERE id = ?");
        return $stmt->execute([$name, $price, $description, $stock, $category_id, $id]);
    }
}

/**
 * Delete product
 */
function deleteProduct($id) {
    global $pdo;
    
    // Get product image before deleting
    $product = getProduct($id);
    
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $result = $stmt->execute([$id]);
    
    // Delete image file if exists
    if ($result && $product && $product['image']) {
        $imagePath = UPLOAD_DIR . $product['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
    
    return $result;
}

/**
 * Get all categories
 */
function getCategories() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Upload product image
 */
function uploadProductImage($file) {
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error occurred'];
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit (5MB)'];
    }
    
    // Get file extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Validate file type
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed: ' . implode(', ', ALLOWED_EXTENSIONS)];
    }
    
    // Generate unique filename
    $filename = uniqid('product_') . '.' . $extension;
    $destination = UPLOAD_DIR . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Failed to save file'];
}

/**
 * Search products
 */
function searchProducts($query) {
    return getProducts(null, $query);
}

/**
 * Get products by category
 */
function getProductsByCategory($category_id, $page = 1) {
    return getProducts($category_id, null, $page);
}

/**
 * Update product stock
 */
function updateStock($product_id, $quantity) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
    return $stmt->execute([$quantity, $product_id, $quantity]);
}

/**
 * Check if product is in stock
 */
function isInStock($product_id) {
    $product = getProduct($product_id);
    return $product && $product['stock'] > 0;
}
?>