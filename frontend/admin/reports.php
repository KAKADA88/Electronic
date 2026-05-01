<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../backend/auth.php';
require_once __DIR__ . '/../../backend/admin.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Get period from URL (default: all)
$period = $_GET['period'] ?? 'all';
$sales = getSalesReport($period);
$orderStats = getOrderStats();
$paymentStats = getPaymentStats();
$categoryStats = getCategoryStats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Reports - Admin Panel</title>
    <link rel="icon" type="image/svg+xml" href="../../assets/images/favicon.svg">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        /* Reports Page Specific Styles - Premium Redesign */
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

        /* Reports Specific Styles */
        .report-filters {
            background: white;
            padding: 25px 35px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            border: 1px solid var(--gray-100);
        }
        
        .filter-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 12px 25px;
            border: 2px solid var(--gray-100);
            background: var(--gray-50);
            border-radius: var(--radius-md);
            cursor: pointer;
            font-weight: 700;
            transition: all var(--transition-base);
            text-decoration: none;
            color: var(--gray-600);
        }
        
        .filter-btn:hover {
            border-color: var(--primary-light);
            color: var(--primary);
            background: white;
        }
        
        .filter-btn.active {
            background: var(--gradient-primary);
            border-color: var(--primary);
            color: white;
            box-shadow: var(--shadow-md);
        }
        
        /* Stats Bar Consistency */
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all var(--transition-base);
            border: 1px solid var(--gray-100);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-light);
        }

        .stat-icon {
            width: 65px;
            height: 65px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            background: var(--gray-50);
            transition: all var(--transition-base);
        }

        .stat-revenue .stat-icon { background: rgba(16, 185, 129, 0.1); }
        .stat-orders .stat-icon { background: rgba(99, 102, 241, 0.1); }
        .stat-avg .stat-icon { background: rgba(245, 158, 11, 0.1); }
        .stat-bestseller .stat-icon { background: rgba(14, 165, 233, 0.1); }

        .stat-label { font-size: 0.9rem; font-weight: 600; color: var(--gray-500); margin-bottom: 5px; }
        .stat-value { font-size: 1.8rem; font-weight: 800; color: var(--gray-900); line-height: 1; }

        /* Report Grid */
        .report-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .report-card {
            background: white;
            padding: 35px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-100);
        }
        
        .report-card-title {
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--gray-900);
        }
        
        .stat-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid var(--gray-50);
        }
        
        .stat-row:last-child { border-bottom: none; }
        .stat-label { color: var(--gray-500); font-weight: 700; font-size: 0.95rem; }
        .stat-value { color: var(--gray-900); font-weight: 800; font-size: 1rem; }
        
        .bestseller-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            border-radius: var(--radius-lg);
            margin-bottom: 15px;
            background: var(--gray-50);
            transition: all var(--transition-base);
            border: 1px solid transparent;
        }
        
        .bestseller-item:hover {
            background: white;
            border-color: var(--primary-light);
            transform: translateX(8px);
            box-shadow: var(--shadow-md);
        }
        
        .bestseller-rank {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: var(--gradient-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 1.2rem;
            box-shadow: var(--shadow-sm);
        }
        
        .bestseller-name { font-weight: 800; color: var(--gray-900); margin-bottom: 5px; font-size: 1.05rem; }
        .bestseller-stats { font-size: 0.9rem; color: var(--gray-500); font-weight: 600; }
        
        @media (max-width: 1200px) {
            .report-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-main { margin-left: 0; max-width: 100vw; }
            .report-filters { flex-direction: column; align-items: stretch; }
            .stats-bar { grid-template-columns: 1fr; }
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
            <a href="reports.php" class="nav-item active">
                <span class="icon">📈</span>
                <span>Reports</span>
            </a>
            <a href="settings.php" class="nav-item">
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
                <h1>📈 Sales Reports</h1>
                <p class="subtitle">Analytics and insights</p>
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
            <!-- Period Filters -->
            <div class="report-filters">
                <h3 style="margin: 0; font-size: 1.1rem;">Select Period:</h3>
                <div class="filter-buttons">
                    <a href="?period=today" class="filter-btn <?php echo $period === 'today' ? 'active' : ''; ?>">Today</a>
                    <a href="?period=week" class="filter-btn <?php echo $period === 'week' ? 'active' : ''; ?>">This Week</a>
                    <a href="?period=month" class="filter-btn <?php echo $period === 'month' ? 'active' : ''; ?>">This Month</a>
                    <a href="?period=all" class="filter-btn <?php echo $period === 'all' ? 'active' : ''; ?>">All Time</a>
                </div>
            </div>
            
            <!-- Summary Stats -->
            <div class="products-stats-bar" style="margin-bottom: 30px;">
                <div class="product-stat-card stat-total">
                    <div class="product-stat-icon">💰</div>
                    <div class="product-stat-info">
                        <div class="product-stat-label">Total Revenue</div>
                        <div class="product-stat-value">$<?php echo number_format($sales['total_revenue'] ?? 0, 2); ?></div>
                    </div>
                </div>
                
                <div class="product-stat-card stat-in-stock">
                    <div class="product-stat-icon">🛒</div>
                    <div class="product-stat-info">
                        <div class="product-stat-label">Total Orders</div>
                        <div class="product-stat-value"><?php echo $sales['total_orders'] ?? 0; ?></div>
                    </div>
                </div>
                
                <div class="product-stat-card stat-low-stock">
                    <div class="product-stat-icon">📊</div>
                    <div class="product-stat-info">
                        <div class="product-stat-label">Avg Order Value</div>
                        <div class="product-stat-value">$<?php echo number_format($sales['avg_order_value'] ?? 0, 2); ?></div>
                    </div>
                </div>
                
                <div class="product-stat-card stat-out-stock">
                    <div class="product-stat-icon">📦</div>
                    <div class="product-stat-info">
                        <div class="product-stat-label">Best Seller</div>
                        <div class="product-stat-value" style="font-size: 1.2rem;">
                            <?php echo !empty($sales['best_sellers']) ? substr($sales['best_sellers'][0]['name'], 0, 15) . '...' : 'N/A'; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Reports Grid -->
            <div class="report-grid">
                <!-- Order Status Breakdown -->
                <div class="report-card">
                    <h3 class="report-card-title">
                        <span>📋</span>
                        Order Status Breakdown
                    </h3>
                    <?php foreach ($orderStats as $stat): ?>
                        <div class="stat-row">
                            <span class="stat-label"><?php echo ucfirst($stat['status']); ?></span>
                            <span class="stat-value"><?php echo $stat['count']; ?> orders ($<?php echo number_format($stat['total'], 2); ?>)</span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Payment Methods -->
                <div class="report-card">
                    <h3 class="report-card-title">
                        <span>💳</span>
                        Payment Methods
                    </h3>
                    <?php if (empty($paymentStats)): ?>
                        <p style="color: var(--gray-500);">No payment data available</p>
                    <?php else: ?>
                        <?php foreach ($paymentStats as $stat): ?>
                            <div class="stat-row">
                                <span class="stat-label"><?php echo ucfirst($stat['payment_method']); ?></span>
                                <span class="stat-value"><?php echo $stat['count']; ?> ($<?php echo number_format($stat['total'], 2); ?>)</span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Category Performance -->
                <div class="report-card">
                    <h3 class="report-card-title">
                        <span>📁</span>
                        Category Performance
                    </h3>
                    <?php foreach ($categoryStats as $stat): ?>
                        <div class="stat-row">
                            <span class="stat-label"><?php echo htmlspecialchars($stat['name']); ?></span>
                            <span class="stat-value"><?php echo $stat['product_count']; ?> products</span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Top 10 Best Sellers -->
                <div class="report-card" style="grid-column: 1 / -1;">
                    <h3 class="report-card-title">
                        <span>🏆</span>
                        Top 10 Best-Selling Products
                    </h3>
                    <?php if (empty($sales['best_sellers'])): ?>
                        <p style="color: var(--gray-500);">No sales data available yet</p>
                    <?php else: ?>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 15px;">
                            <?php foreach (array_slice($sales['best_sellers'], 0, 10) as $index => $product): ?>
                                <div class="bestseller-item">
                                    <div class="bestseller-rank"><?php echo $index + 1; ?></div>
                                    <div class="bestseller-info">
                                        <div class="bestseller-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                        <div class="bestseller-stats">
                                            Sold: <?php echo $product['total_sold']; ?> | 
                                            Revenue: $<?php echo number_format($product['total_revenue'], 2); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script src="../../assets/js/script.js"></script>
</body>
</html>
