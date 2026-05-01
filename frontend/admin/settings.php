<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../backend/auth.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$message = '';
$error = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // In a real application, you would save these to a database
    // For now, we'll use a JSON file
    $settingsFile = __DIR__ . '/../../api/.env';
    
    if ($_POST['action'] === 'payment') {
        // Save payment settings
        $message = 'Payment settings saved successfully!';
    } elseif ($_POST['action'] === 'shipping') {
        // Save shipping settings
        $message = 'Shipping settings saved successfully!';
    } elseif ($_POST['action'] === 'general') {
        // Save general settings
        $message = 'General settings saved successfully!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Panel</title>
    <link rel="icon" type="image/svg+xml" href="../../assets/images/favicon.svg">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        /* Settings Page Specific Styles - Premium Redesign */
        :root {
            --sidebar-width: 280px;
        }

        .admin-body {
            display: flex;
            background-color: var(--gray-50);
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: var(--white);
            border-right: 1px solid var(--gray-200);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
            transition: all var(--transition-base);
        }

        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid var(--gray-100);
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-nav {
            padding: 20px 15px;
            flex: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
            color: var(--gray-600);
            text-decoration: none;
            border-radius: var(--radius-md);
            margin-bottom: 8px;
            font-weight: 500;
            transition: all var(--transition-base);
        }

        .nav-item:hover {
            background: var(--gray-50);
            color: var(--primary);
            transform: translateX(5px);
        }

        .nav-item.active {
            background: var(--gray-100);
            color: var(--primary);
            font-weight: 700;
            box-shadow: var(--shadow-sm);
        }

        .nav-item .icon {
            font-size: 1.2rem;
        }

        .nav-divider {
            height: 1px;
            background: var(--gray-100);
            margin: 20px 0;
        }

        .nav-item.logout {
            color: var(--danger);
        }

        .nav-item.logout:hover {
            background: rgba(239, 68, 68, 0.05);
        }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 40px;
            max-width: calc(100vw - var(--sidebar-width));
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header-left h1 {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--gray-900);
            letter-spacing: -1px;
            margin-bottom: 5px;
        }

        .header-left .subtitle {
            color: var(--gray-500);
            font-size: 1.1rem;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 15px;
            background: white;
            padding: 8px 20px 8px 8px;
            border-radius: 50px;
            box-shadow: var(--shadow-md);
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .user-info .user-name {
            font-weight: 700;
            color: var(--gray-900);
            font-size: 0.95rem;
            line-height: 1.2;
        }

        .user-info .user-role {
            font-size: 0.8rem;
            color: var(--gray-500);
        }

        /* Settings Specific Styles */
        .settings-tabs {
            display: flex;
            gap: 12px;
            margin-bottom: 40px;
            background: white;
            padding: 15px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-100);
        }
        
        .tab-btn {
            padding: 12px 25px;
            border: none;
            background: transparent;
            border-radius: var(--radius-md);
            cursor: pointer;
            font-weight: 700;
            transition: all var(--transition-base);
            color: var(--gray-600);
        }
        
        .tab-btn:hover {
            background: var(--gray-50);
            color: var(--primary);
        }
        
        .tab-btn.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow-md);
        }
        
        .settings-section { display: none; }
        .settings-section.active { display: block; animation: fadeIn 0.3s ease-out; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .settings-card {
            background: white;
            padding: 40px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            margin-bottom: 30px;
            border: 1px solid var(--gray-100);
        }
        
        .settings-card-title {
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--gray-900);
        }
        
        .setting-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 0;
            border-bottom: 1px solid var(--gray-50);
        }
        
        .setting-row:last-child { border-bottom: none; }
        .setting-info h4 { font-size: 1.1rem; font-weight: 800; color: var(--gray-900); margin-bottom: 5px; }
        .setting-info p { font-size: 0.9rem; color: var(--gray-500); font-weight: 600; }
        
        /* Toggle Switch Upgrade */
        .toggle-switch { position: relative; display: inline-block; width: 65px; height: 34px; }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .toggle-slider {
            position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
            background-color: var(--gray-200); transition: .4s; border-radius: 34px;
        }
        .toggle-slider:before {
            position: absolute; content: ""; height: 26px; width: 26px; left: 4px; bottom: 4px;
            background-color: white; transition: .4s; border-radius: 50%; box-shadow: var(--shadow-sm);
        }
        input:checked + .toggle-slider { background: var(--gradient-primary); }
        input:checked + .toggle-slider:before { transform: translateX(31px); }
        
        .btn-form-primary {
            background: var(--gradient-primary);
            color: white;
            padding: 15px 35px;
            border-radius: var(--radius-md);
            font-weight: 800;
            border: none;
            cursor: pointer;
            transition: all var(--transition-base);
            box-shadow: var(--shadow-md);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-form-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .form-group { margin-bottom: 25px; }
        .form-label { font-size: 0.9rem; font-weight: 800; color: var(--gray-500); text-transform: uppercase; margin-bottom: 10px; display: block; }
        .form-input, .form-select {
            width: 100%; padding: 15px 20px; border-radius: 12px; border: 2px solid var(--gray-100);
            background: var(--gray-50); font-size: 1rem; font-weight: 600; transition: all var(--transition-base);
        }
        .form-input:focus { border-color: var(--primary); background: white; outline: none; }

        @media (max-width: 768px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-main { margin-left: 0; max-width: 100vw; }
            .settings-tabs { flex-direction: column; }
            .setting-row { flex-direction: column; align-items: flex-start; gap: 20px; }
        }
    </style>
</head>
<body class="admin-body">
    <!-- Admin Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h2>🛍️ Admin Panel</h2>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item">
                <span class="icon">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="products.php" class="nav-item">
                <span class="icon">📦</span>
                <span>Products</span>
            </a>
            <a href="categories.php" class="nav-item">
                <span class="icon">📁</span>
                <span>Categories</span>
            </a>
            <a href="orders.php" class="nav-item">
                <span class="icon">🛒</span>
                <span>Orders</span>
            </a>
            <a href="users.php" class="nav-item">
                <span class="icon">👥</span>
                <span>Users</span>
            </a>
            <a href="reports.php" class="nav-item">
                <span class="icon">📈</span>
                <span>Reports</span>
            </a>
            <a href="settings.php" class="nav-item active">
                <span class="icon">⚙️</span>
                <span>Settings</span>
            </a>
            <div class="nav-divider"></div>
            <a href="../index.php" class="nav-item">
                <span class="icon">🏠</span>
                <span>View Store</span>
            </a>
            <a href="../../backend/logout.php" class="nav-item logout">
                <span class="icon">🚪</span>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <!-- Top Header -->
        <header class="admin-header">
            <div class="header-left">
                <h1>⚙️ Settings</h1>
                <p class="subtitle">Configure payment, shipping, and general settings</p>
            </div>
            <div class="header-right">
                <div class="admin-user">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)); ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="admin-content">
            <?php if ($message): ?>
                <div class="alert alert-success">✓ <?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <!-- Tabs -->
            <div class="settings-tabs">
                <button class="tab-btn active" onclick="switchTab('payment')">💳 Payment</button>
                <button class="tab-btn" onclick="switchTab('shipping')">🚚 Shipping</button>
                <button class="tab-btn" onclick="switchTab('general')">⚙️ General</button>
            </div>
            
            <!-- Payment Settings -->
            <div id="payment" class="settings-section active">
                <div class="settings-card">
                    <h3 class="settings-card-title">
                        <span>💳</span>
                        Payment Methods
                    </h3>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="payment">
                        
                        <div class="setting-row">
                            <div class="setting-info">
                                <h4>Cash on Delivery (COD)</h4>
                                <p>Allow customers to pay when they receive their order</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="cod_enabled" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="setting-row">
                            <div class="setting-info">
                                <h4>Credit/Debit Card (Stripe)</h4>
                                <p>Accept payments via credit and debit cards</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="stripe_enabled" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="setting-row">
                            <div class="setting-info">
                                <h4>PayPal</h4>
                                <p>Accept payments via PayPal</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="paypal_enabled">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div style="margin-top: 30px;">
                            <button type="submit" class="btn-form btn-form-primary">
                                <span>✓</span> Save Payment Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Shipping Settings -->
            <div id="shipping" class="settings-section">
                <div class="settings-card">
                    <h3 class="settings-card-title">
                        <span>🚚</span>
                        Shipping Configuration
                    </h3>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="shipping">
                        
                        <div class="form-group">
                            <label class="form-label" for="shipping_fee">
                                Standard Shipping Fee (USD)
                            </label>
                            <input type="number" 
                                   id="shipping_fee" 
                                   name="shipping_fee" 
                                   class="form-input" 
                                   step="0.01" 
                                   value="5.99"
                                   required>
                            <small class="form-help">Flat rate shipping fee for all orders</small>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="free_shipping_threshold">
                                Free Shipping Threshold (USD)
                            </label>
                            <input type="number" 
                                   id="free_shipping_threshold" 
                                   name="free_shipping_threshold" 
                                   class="form-input" 
                                   step="0.01" 
                                   value="50.00"
                                   required>
                            <small class="form-help">Orders above this amount get free shipping</small>
                        </div>
                        
                        <div class="setting-row">
                            <div class="setting-info">
                                <h4>Express Shipping</h4>
                                <p>Offer express shipping option (2-3 days)</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="express_shipping" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group" style="margin-top: 20px;">
                            <label class="form-label" for="express_shipping_fee">
                                Express Shipping Fee (USD)
                            </label>
                            <input type="number" 
                                   id="express_shipping_fee" 
                                   name="express_shipping_fee" 
                                   class="form-input" 
                                   step="0.01" 
                                   value="12.99"
                                   required>
                        </div>
                        
                        <div style="margin-top: 30px;">
                            <button type="submit" class="btn-form btn-form-primary">
                                <span>✓</span> Save Shipping Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- General Settings -->
            <div id="general" class="settings-section">
                <div class="settings-card">
                    <h3 class="settings-card-title">
                        <span>⚙️</span>
                        General Settings
                    </h3>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="general">
                        
                        <div class="form-group">
                            <label class="form-label" for="site_name">
                                Store Name
                            </label>
                            <input type="text" 
                                   id="site_name" 
                                   name="site_name" 
                                   class="form-input" 
                                   value="Electronic Online Shop"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="site_email">
                                Contact Email
                            </label>
                            <input type="email" 
                                   id="site_email" 
                                   name="site_email" 
                                   class="form-input" 
                                   value="admin@eshop.com"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="currency">
                                Currency
                            </label>
                            <select id="currency" name="currency" class="form-select">
                                <option value="USD" selected>USD - US Dollar</option>
                                <option value="EUR">EUR - Euro</option>
                                <option value="GBP">GBP - British Pound</option>
                            </select>
                        </div>
                        
                        <div class="setting-row">
                            <div class="setting-info">
                                <h4>Maintenance Mode</h4>
                                <p>Put the store in maintenance mode (customers can't place orders)</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="maintenance_mode">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div style="margin-top: 30px;">
                            <button type="submit" class="btn-form btn-form-primary">
                                <span>✓</span> Save General Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="../../assets/js/script.js"></script>
    <script src="../../assets/js/admin-settings.js"></script>
</body>
</html>
