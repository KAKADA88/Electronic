<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../backend/admin.php';
require_once __DIR__ . '/../../backend/auth.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$summary = getDashboardSummary();
$sales = $summary['sales'];
$low_stock = $summary['low_stock'];
$users_list = $summary['users'];
$orders_list = $summary['orders'];
$recent_orders = array_slice($orders_list, 0, 5);
$recent_activities = $summary['recent_activities'];

$pageTitle = 'Admin Dashboard';
include 'includes/header.php';
?>

<!-- Quick Stats -->
<div class="row g-4 mb-5" data-aos="fade-up">
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-success text-success"><i class="fas fa-dollar-sign"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Total Revenue</div>
            <h2 class="fw-900 mb-0">$<?php echo number_format($sales['total_revenue'] ?? 0, 2); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-primary text-primary"><i class="fas fa-shopping-cart"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Total Orders</div>
            <h2 class="fw-900 mb-0"><?php echo count($orders_list); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-info text-info"><i class="fas fa-users"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Total Users</div>
            <h2 class="fw-900 mb-0"><?php echo count($users_list); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-warning text-warning"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Stock Alerts</div>
            <h2 class="fw-900 mb-0"><?php echo count($low_stock); ?></h2>
        </div>
    </div>
</div>

<div class="row g-5">
    <!-- Recent Orders -->
    <div class="col-lg-8" data-aos="fade-right">
        <div class="admin-card-premium h-100">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-900 mb-0">Recent Orders</h5>
                <a href="orders.php" class="btn btn-link fw-bold text-decoration-none">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table premium-table mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td><span class="fw-900 text-primary">#<?php echo $order['id']; ?></span></td>
                                <td>
                                    <div class="fw-bold small"><?php echo htmlspecialchars($order['customer_name'] ?? 'N/A'); ?></div>
                                </td>
                                <td><div class="fw-900 text-dark">$<?php echo number_format($order['total_price'], 2); ?></div></td>
                                <td>
                                    <span class="badge-premium-admin status-<?php echo $order['status']; ?>">
                                        <?php echo $order['status']; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Inventory Alert -->
    <div class="col-lg-4" data-aos="fade-left">
        <div class="admin-card-premium h-100">
            <div class="p-4 border-bottom">
                <h5 class="fw-900 mb-0">Inventory Alerts</h5>
            </div>
            <div class="p-4">
                <?php if (empty($low_stock)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle text-success fs-1 mb-3"></i>
                        <h6 class="fw-bold text-secondary">All items in stock</h6>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($low_stock, 0, 5) as $product): ?>
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="bg-soft-warning text-warning p-3 rounded-4">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold small text-dark"><?php echo htmlspecialchars($product['name']); ?></div>
                                <div class="extra-small text-danger fw-800">Only <?php echo $product['stock']; ?> remaining</div>
                            </div>
                            <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-white border rounded-pill btn-sm fw-bold">Restock</a>
                        </div>
                    <?php endforeach; ?>
                    <a href="products.php" class="btn btn-soft-primary w-100 rounded-4 py-3 fw-800">Manage Inventory</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-5" data-aos="fade-up">
    <h5 class="fw-900 mb-4">Quick Operations</h5>
    <div class="row g-4">
        <div class="col-md-2">
            <a href="add_product.php" class="stat-card-premium text-center text-decoration-none d-block">
                <div class="stat-icon-box bg-soft-primary text-primary mx-auto mb-3"><i class="fas fa-plus"></i></div>
                <div class="fw-800 text-dark small">New Product</div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="categories.php" class="stat-card-premium text-center text-decoration-none d-block">
                <div class="stat-icon-box bg-soft-info text-info mx-auto mb-3"><i class="fas fa-tags"></i></div>
                <div class="fw-800 text-dark small">Categories</div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="reports.php" class="stat-card-premium text-center text-decoration-none d-block">
                <div class="stat-icon-box bg-soft-success text-success mx-auto mb-3"><i class="fas fa-chart-line"></i></div>
                <div class="fw-800 text-dark small">Analytics</div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="settings.php" class="stat-card-premium text-center text-decoration-none d-block">
                <div class="stat-icon-box bg-soft-warning text-warning mx-auto mb-3"><i class="fas fa-cog"></i></div>
                <div class="fw-800 text-dark small">Settings</div>
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
