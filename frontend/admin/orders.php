<?php
session_start();
require_once '../../backend/orders.php';
require_once __DIR__ . '/../../backend/auth.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$orders = getOrders();
$total_orders = count($orders);
$pending_orders = array_filter($orders, function($o) { return $o['status'] == 'pending'; });
$paid_orders = array_filter($orders, function($o) { return $o['status'] == 'paid'; });
$shipped_orders = array_filter($orders, function($o) { return $o['status'] == 'shipped'; });
$total_revenue = array_sum(array_map(function($o) { return $o['total_price']; }, $orders));

$pageTitle = 'Manage Orders';
include 'includes/header.php';
?>

<!-- Stats Grid -->
<div class="row g-4 mb-5" data-aos="fade-up">
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-primary text-primary"><i class="fas fa-shopping-bag"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Total Orders</div>
            <h2 class="fw-900 mb-0"><?php echo $total_orders; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-success text-success"><i class="fas fa-coins"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Total Revenue</div>
            <h2 class="fw-900 mb-0">$<?php echo number_format($total_revenue, 2); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-warning text-warning"><i class="fas fa-clock"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Pending</div>
            <h2 class="fw-900 mb-0"><?php echo count($pending_orders); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-info text-info"><i class="fas fa-truck"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Shipped</div>
            <h2 class="fw-900 mb-0"><?php echo count($shipped_orders); ?></h2>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="admin-card-premium" data-aos="fade-up">
    <div class="p-4 bg-light border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-900 mb-0">Order History</h5>
        <div class="d-flex gap-3">
            <div class="input-group input-group-sm" style="width: 250px;">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-secondary"></i></span>
                <input type="text" class="form-control border-start-0" id="orderSearch" placeholder="Search orders...">
            </div>
            <select class="form-select form-select-sm" id="statusFilter" style="width: 150px;">
                <option value="all">All Status</option>
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
                <option value="shipped">Shipped</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table premium-table mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="ordersTableBody">
                <?php foreach ($orders as $order): ?>
                    <tr class="order-row" data-status="<?php echo htmlspecialchars($order['status'] ?? 'pending'); ?>" data-search="<?php echo htmlspecialchars(strtolower('#' . $order['id'] . ' ' . ($order['user_name'] ?? ''))); ?>">
                        <td><span class="fw-900 text-primary">#<?php echo $order['id']; ?></span></td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="user-avatar-small" style="width: 35px; height: 35px; font-size: 0.8rem;">
                                    <?php echo strtoupper(substr($order['user_name'] ?? 'C', 0, 1)); ?>
                                </div>
                                <div>
                                    <div class="fw-bold small"><?php echo htmlspecialchars($order['user_name'] ?? 'Guest'); ?></div>
                                    <div class="extra-small text-secondary fw-bold">ID: <?php echo $order['user_id']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td><div class="fw-900 text-dark">$<?php echo number_format($order['total_price'], 2); ?></div></td>
                        <td>
                            <span class="badge-premium-admin status-<?php echo $order['status']; ?>">
                                <?php echo $order['status']; ?>
                            </span>
                        </td>
                        <td><span class="text-secondary small fw-bold"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></span></td>
                        <td class="text-end">
                            <form action="../../backend/update_order.php" method="POST" class="d-inline-flex gap-2">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" class="form-select form-select-sm rounded-3" style="width: 120px;">
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="paid" <?php echo $order['status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                    <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                </select>
                                <button type="submit" class="btn-action-admin bg-soft-primary text-primary" title="Update Status">
                                    <i class="fas fa-check"></i>
                                </button>
                                <a href="../order_details.php?id=<?php echo $order['id']; ?>" class="btn-action-admin bg-soft-info text-info" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('orderSearch');
        const statusFilter = document.getElementById('statusFilter');
        const rows = document.querySelectorAll('.order-row');

        function filterOrders() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusValue = statusFilter.value;

            rows.forEach(row => {
                const searchData = row.dataset.search;
                const status = row.dataset.status;
                const matchesSearch = searchData.includes(searchTerm);
                const matchesStatus = statusValue === 'all' || status === statusValue;
                row.style.display = matchesSearch && matchesStatus ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterOrders);
        statusFilter.addEventListener('change', filterOrders);
    });
</script>

<?php include 'includes/footer.php'; ?>
