<?php
session_start();
require_once '../../backend/admin.php';
require_once __DIR__ . '/../../backend/auth.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$users = getUsers();
$total_users = count($users);
$admin_users = array_filter($users, function($u) { return $u['role'] == 'admin'; });
$customer_users = array_filter($users, function($u) { return $u['role'] == 'customer'; });
$blocked_users = array_filter($users, function($u) { return isset($u['is_active']) && !$u['is_active']; });

$pageTitle = 'Manage Users';
include 'includes/header.php';
?>

<!-- Stats Grid -->
<div class="row g-4 mb-5" data-aos="fade-up">
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-primary text-primary"><i class="fas fa-users"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Total Users</div>
            <h2 class="fw-900 mb-0"><?php echo $total_users; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-info text-info"><i class="fas fa-user-shield"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Admins</div>
            <h2 class="fw-900 mb-0"><?php echo count($admin_users); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-success text-success"><i class="fas fa-user-tag"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Customers</div>
            <h2 class="fw-900 mb-0"><?php echo count($customer_users); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-danger text-danger"><i class="fas fa-user-slash"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Blocked</div>
            <h2 class="fw-900 mb-0"><?php echo count($blocked_users); ?></h2>
        </div>
    </div>
</div>

<!-- Alerts -->
<?php if (isset($_GET['success']) || isset($_GET['error'])): ?>
    <div class="mb-4" data-aos="fade-down">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-soft-success border-0 rounded-4 p-3 d-flex align-items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <div class="fw-bold small">
                    <?php 
                        $msg = $_GET['success'];
                        if ($msg == 'user_deleted') echo "User successfully removed.";
                        if ($msg == 'user_blocked') echo "User access restricted.";
                        if ($msg == 'user_unblocked') echo "User access restored.";
                        if ($msg == 'role_updated') echo "Permissions updated.";
                    ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-soft-danger border-0 rounded-4 p-3 d-flex align-items-center gap-3">
                <i class="fas fa-exclamation-circle"></i>
                <div class="fw-bold small">
                    <?php 
                        $msg = $_GET['error'];
                        if ($msg == 'self_delete') echo "Security Alert: You cannot delete yourself.";
                        if ($msg == 'self_block') echo "Security Alert: You cannot block yourself.";
                        if ($msg == 'delete_failed') echo "System Error: Operation failed.";
                    ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Actions & Filter -->
<div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
    <div class="d-flex gap-3 flex-grow-1">
        <div class="input-group" style="max-width: 400px;">
            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-secondary"></i></span>
            <input type="text" class="form-control border-start-0" id="userSearch" placeholder="Search by name or email...">
        </div>
        <select class="form-select" id="roleFilter" style="width: 180px;">
            <option value="all">All Roles</option>
            <option value="admin">Administrators</option>
            <option value="customer">Customers</option>
        </select>
    </div>
</div>

<!-- Users Table -->
<div class="admin-card-premium" data-aos="fade-up">
    <div class="table-responsive">
        <table class="table premium-table mb-0">
            <thead>
                <tr>
                    <th>User Profile</th>
                    <th>Account Role</th>
                    <th>Status</th>
                    <th class="text-end">Management Actions</th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                <?php foreach ($users as $user): 
                    $isActive = isset($user['is_active']) ? $user['is_active'] : true;
                ?>
                    <tr class="user-row" data-role="<?php echo htmlspecialchars($user['role'] ?? 'customer'); ?>" data-search="<?php echo htmlspecialchars(strtolower(($user['name'] ?? '') . ' ' . ($user['email'] ?? ''))); ?>">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="user-avatar-small shadow-sm">
                                    <?php echo strtoupper(substr($user['name'] ?? 'U', 0, 1)); ?>
                                </div>
                                <div>
                                    <div class="fw-900 text-dark"><?php echo htmlspecialchars($user['name'] ?? 'Anonymous'); ?></div>
                                    <div class="extra-small text-secondary fw-bold"><?php echo htmlspecialchars($user['email'] ?? 'No email'); ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge-premium-admin <?php echo $user['role'] == 'admin' ? 'bg-soft-danger text-danger' : 'bg-soft-info text-info'; ?>">
                                <?php echo $user['role']; ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="dot <?php echo $isActive ? 'bg-success' : 'bg-danger'; ?>" style="width: 8px; height: 8px; border-radius: 50%;"></div>
                                <span class="fw-bold small <?php echo $isActive ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo $isActive ? 'Active' : 'Blocked'; ?>
                                </span>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end align-items-center gap-2">
                                <form action="../../backend/update_user.php" method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="role" class="form-select form-select-sm rounded-3" style="width: 120px;">
                                        <option value="customer" <?php echo $user['role'] == 'customer' ? 'selected' : ''; ?>>Customer</option>
                                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                    <button type="submit" class="btn-action-admin bg-soft-primary text-primary" title="Update Role">
                                        <i class="fas fa-user-tag"></i>
                                    </button>
                                </form>
                                
                                <div class="vr mx-2"></div>

                                <?php if ($isActive): ?>
                                    <a href="../../backend/update_user_status.php?id=<?php echo $user['id']; ?>&status=0" class="btn-action-admin bg-soft-warning text-warning" title="Block Access">
                                        <i class="fas fa-ban"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="../../backend/update_user_status.php?id=<?php echo $user['id']; ?>&status=1" class="btn-action-admin bg-soft-success text-success" title="Restore Access">
                                        <i class="fas fa-check-circle"></i>
                                    </a>
                                <?php endif; ?>

                                <a href="../../backend/delete_user.php?id=<?php echo $user['id']; ?>" 
                                   class="btn-action-admin bg-soft-danger text-danger" 
                                   title="Delete User"
                                   onclick="return confirm('Permanently delete this user account?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('userSearch');
        const roleFilter = document.getElementById('roleFilter');
        const rows = document.querySelectorAll('.user-row');

        function filterUsers() {
            const searchTerm = searchInput.value.toLowerCase();
            const roleValue = roleFilter.value;

            rows.forEach(row => {
                const searchData = row.dataset.search;
                const role = row.dataset.role;
                const matchesSearch = searchData.includes(searchTerm);
                const matchesRole = roleValue === 'all' || role === roleValue;
                row.style.display = matchesSearch && matchesRole ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterUsers);
        roleFilter.addEventListener('change', filterUsers);
    });
</script>

<?php include 'includes/footer.php'; ?>
