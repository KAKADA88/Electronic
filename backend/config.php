<?php
/**
 * Database Configuration & Site Settings
 * Electronic Online Shop - Production Ready
 */

// Prevent direct access
if (!defined('APP_NAME')) {
    define('APP_NAME', 'Electronic Online Shop');
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecommerce_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site configuration
define('SITE_URL', 'http://localhost/commerce');
define('SITE_NAME', 'Electronic Online Shop');

// File upload settings
define('UPLOAD_DIR', dirname(__DIR__) . '/assets/images/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Session settings
define('SESSION_LIFETIME', 3600 * 24); // 24 hours
define('SESSION_NAME', 'electronic_shop_session');

// Security settings
define('CSRF_TOKEN_NAME', 'csrf_token');

// Pagination
define('PRODUCTS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 20);

// Low stock threshold
define('LOW_STOCK_THRESHOLD', 10);

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', dirname(__DIR__) . '/logs/error.log');

// Timezone
date_default_timezone_set('UTC');

// Database connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // Log error and show user-friendly message
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}

// Create upload directory if it doesn't exist
if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0775, true);
}

// Create logs directory if it doesn't exist
$logDir = dirname(__DIR__) . '/logs/';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0775, true);
}
?>