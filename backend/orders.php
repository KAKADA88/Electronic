<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

function createOrder($user_id, $cart_items, $shipping_address = '', $payment_method = 'cod', $notes = '') {
    global $pdo;
    
    $subtotal = 0;
    foreach ($cart_items as $item) {
        $subtotal += $item['quantity'] * $item['price'];
    }
    
    // Calculate simple tax and shipping
    $tax = $subtotal * 0.08; // 8% tax
    $shipping_cost = ($subtotal > 1000) ? 0 : 50; 
    $total = $subtotal + $tax + $shipping_cost;
    
    $order_number = 'ORD-' . strtoupper(uniqid());
    
    $pdo->beginTransaction();
    try {
        // First, check which columns exist in the orders table to avoid failures
        $stmt = $pdo->query("SHOW COLUMNS FROM orders");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $order_data = [
            'user_id' => $user_id,
            'total_price' => $total,
            'status' => 'pending',
            'payment_method' => $payment_method,
            'shipping_address' => $shipping_address
        ];

        // Add optional columns if they exist
        if (in_array('order_number', $columns)) $order_data['order_number'] = $order_number;
        if (in_array('subtotal', $columns)) $order_data['subtotal'] = $subtotal;
        if (in_array('tax', $columns)) $order_data['tax'] = $tax;
        if (in_array('shipping_cost', $columns)) $order_data['shipping_cost'] = $shipping_cost;
        if (in_array('notes', $columns)) $order_data['notes'] = $notes;
        
        $col_names = implode(', ', array_keys($order_data));
        $placeholders = implode(', ', array_fill(0, count($order_data), '?'));
        
        $stmt = $pdo->prepare("INSERT INTO orders ($col_names) VALUES ($placeholders)");
        $stmt->execute(array_values($order_data));
        $order_id = $pdo->lastInsertId();

        // Handle order items
        $stmt = $pdo->query("SHOW COLUMNS FROM order_items");
        $item_columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($cart_items as $item) {
            $item_data = [
                'order_id' => $order_id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ];

            if (in_array('product_name', $item_columns)) $item_data['product_name'] = $item['name'];
            if (in_array('total', $item_columns)) $item_data['total'] = $item['quantity'] * $item['price'];

            $i_col_names = implode(', ', array_keys($item_data));
            $i_placeholders = implode(', ', array_fill(0, count($item_data), '?'));

            $stmt = $pdo->prepare("INSERT INTO order_items ($i_col_names) VALUES ($i_placeholders)");
            $stmt->execute(array_values($item_data));
            
            // Update stock
            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['product_id']]);
        }
        
        $pdo->commit();
        return $order_id;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Order creation failed: " . $e->getMessage());
        return false;
    }
}

function getOrders($user_id = null) {
    global $pdo;
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getOrderDetails($order_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
    $stmt->execute([$order_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function updateOrderStatus($order_id, $status) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $order_id]);
}

function getOrder($order_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>