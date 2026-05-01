<?php
require_once 'config.php';
require_once __DIR__ . '/auth.php';

/**
 * Get all users
 */
function getUsers() {
    global $pdo;
    $stmt = $pdo->query("SELECT id, name, email, role, phone, address, is_active, created_at FROM users ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get sales report with detailed statistics
 */
function getSalesReport($period = 'all') {
    global $pdo;
    
    $whereClause = "WHERE status = 'paid'";
    
    if ($period === 'today') {
        $whereClause .= " AND DATE(created_at) = CURDATE()";
    } elseif ($period === 'week') {
        $whereClause .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    } elseif ($period === 'month') {
        $whereClause .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
    }
    
    $stmt = $pdo->query("
        SELECT 
            COUNT(*) as total_orders, 
            SUM(total_price) as total_revenue,
            AVG(total_price) as avg_order_value,
            MIN(total_price) as min_order,
            MAX(total_price) as max_order
        FROM orders 
        $whereClause
    ");
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get best-selling products
    $stmt = $pdo->query("
        SELECT 
            p.name, 
            p.image,
            SUM(oi.quantity) as total_sold,
            SUM(oi.quantity * oi.price) as total_revenue
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        JOIN orders o ON oi.order_id = o.id
        WHERE o.status = 'paid'
        GROUP BY p.id
        ORDER BY total_sold DESC
        LIMIT 10
    ");
    $stats['best_sellers'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get daily revenue for chart (last 30 days)
    $stmt = $pdo->query("
        SELECT 
            DATE(created_at) as date,
            COUNT(*) as orders,
            SUM(total_price) as revenue
        FROM orders
        WHERE status = 'paid' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY DATE(created_at)
        ORDER BY date ASC
    ");
    $stats['daily_revenue'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return $stats;
}

/**
 * Get low stock products
 */
function getLowStockProducts($threshold = 10) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE stock < ? ORDER BY stock ASC");
    $stmt->execute([$threshold]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get all orders
 */
function getOrders($status = null, $limit = null) {
    global $pdo;
    
    $sql = "SELECT o.*, u.name as customer_name, u.email as customer_email 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Update user role
 */
function updateUserRole($user_id, $role) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
    return $stmt->execute([$role, $user_id]);
}

/**
 * Update user status (block/unblock)
 */
function updateUserStatus($user_id, $is_active) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET is_active = ? WHERE id = ?");
    return $stmt->execute([$is_active, $user_id]);
}

/**
 * Get order statistics
 */
function getOrderStats() {
    global $pdo;
    
    $stmt = $pdo->query("
        SELECT 
            status,
            COUNT(*) as count,
            SUM(total_price) as total
        FROM orders
        GROUP BY status
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get category statistics
 */
function getCategoryStats() {
    global $pdo;
    
    $stmt = $pdo->query("
        SELECT 
            c.name,
            COUNT(p.id) as product_count,
            SUM(p.stock) as total_stock
        FROM categories c
        LEFT JOIN products p ON c.id = p.category_id
        GROUP BY c.id
        ORDER BY product_count DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get recent activities (latest orders, new users, etc.)
 */
function getRecentActivities($limit = 10) {
    global $pdo;
    
    $activities = [];
    
    // Recent orders with customer name from users table
    $stmt = $pdo->query("
        SELECT 
            'order' as type, 
            o.id, 
            u.name as customer_name, 
            o.total_price, 
            o.status, 
            o.created_at
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        ORDER BY o.created_at DESC
        LIMIT $limit
    ");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // New users
    $stmt = $pdo->query("
        SELECT 
            'user' as type, 
            id, 
            name as customer_name, 
            email, 
            created_at
        FROM users
        ORDER BY created_at DESC
        LIMIT $limit
    ");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Merge and sort by date
    $activities = array_merge($orders, $users);
    usort($activities, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
    
    return array_slice($activities, 0, $limit);
}

/**
 * Update order status
 */
function updateOrderStatus($order_id, $status) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $order_id]);
}

/**
 * Get payment statistics
 */
function getPaymentStats() {
    global $pdo;
    
    $stmt = $pdo->query("
        SELECT 
            payment_method,
            COUNT(*) as count,
            SUM(total_price) as total
        FROM orders
        WHERE payment_method IS NOT NULL
        GROUP BY payment_method
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get shipping statistics
 */
function getShippingStats() {
    global $pdo;
    
    $stmt = $pdo->query("
        SELECT 
            shipping_method,
            COUNT(*) as count,
            AVG(shipping_fee) as avg_fee
        FROM orders
        WHERE shipping_method IS NOT NULL
        GROUP BY shipping_method
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Delete user
 */
function deleteUser($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    return $stmt->execute([$user_id]);
}

/**
 * Get dashboard summary
 */
function getDashboardSummary() {
    return [
        'sales' => getSalesReport(),
        'low_stock' => getLowStockProducts(),
        'users' => getUsers(),
        'orders' => getOrders(),
        'order_stats' => getOrderStats(),
        'category_stats' => getCategoryStats(),
        'payment_stats' => getPaymentStats(),
        'recent_activities' => getRecentActivities(15)
    ];
}
?>