<?php
session_start();
require_once __DIR__ . '/../backend/auth.php';
require_once '../backend/config.php';

// Require login
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Get current user data
$user = getCurrentUserData();
$message = '';
$messageType = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = sanitizeInput($_POST['name']);
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $address = sanitizeInput($_POST['address'] ?? '');
    
    if (!empty($name)) {
        // Handle avatar upload
        $avatar = $user['avatar'];
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../assets/images/uploads/avatars/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                $fileName = 'avatar_' . $user['id'] . '_' . time() . '.' . $fileExtension;
                $uploadPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadPath)) {
                    // Delete old avatar if exists
                    if ($avatar && file_exists('../assets/images/uploads/avatars/' . $avatar)) {
                        unlink('../assets/images/uploads/avatars/' . $avatar);
                    }
                    $avatar = $fileName;
                }
            }
        }
        
        // Update user profile
        if (updateUserProfile($user['id'], $name, $phone, $address, $avatar)) {
            // Update session
            $_SESSION['user_name'] = $name;
            $message = 'Profile updated successfully!';
            $messageType = 'success';
            $user = getCurrentUserData(); // Refresh user data
        } else {
            $message = 'Failed to update profile. Please try again.';
            $messageType = 'error';
        }
    } else {
        $message = 'Name is required';
        $messageType = 'error';
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $oldPassword = $_POST['old_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    if ($newPassword !== $confirmPassword) {
        $message = 'New passwords do not match';
        $messageType = 'error';
    } elseif (strlen($newPassword) < 6) {
        $message = 'Password must be at least 6 characters';
        $messageType = 'error';
    } else {
        $result = changePassword($user['id'], $oldPassword, $newPassword);
        $message = $result['message'];
        $messageType = $result['success'] ? 'success' : 'error';
    }
}

$pageTitle = 'My Profile';
include 'includes/header.php';
?>

<style>
    .profile-container {
        padding-top: 60px;
        padding-bottom: 100px;
    }

    .profile-card-premium {
        background: white;
        border-radius: 40px;
        padding: 50px 40px;
        text-align: center;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 20px 50px rgba(0,0,0,0.05);
        position: sticky;
        top: 120px;
    }

    .profile-avatar-wrapper {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        margin: 0 auto 30px;
        position: relative;
        padding: 8px;
        background: var(--gradient-primary);
    }

    .profile-avatar-inner {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        overflow: hidden;
        border: 5px solid white;
        background: #f8fafc;
    }

    .profile-avatar-inner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-edit-badge {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 45px;
        height: 45px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        cursor: pointer;
        color: var(--primary);
        border: none;
    }

    .section-card-premium {
        background: white;
        border-radius: 35px;
        padding: 45px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        margin-bottom: 40px;
    }

    .form-label-premium {
        font-weight: 800;
        color: #64748b;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }

    .form-control-premium {
        padding: 15px 25px;
        border-radius: 18px;
        border: 2px solid #f1f5f9;
        background: #f8fafc;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.3s ease;
    }

    .form-control-premium:focus {
        background: white;
        border-color: var(--primary);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.05);
        outline: none;
    }

    .btn-save-premium {
        padding: 15px 40px;
        border-radius: 18px;
        font-weight: 800;
        background: var(--gradient-primary);
        color: white;
        border: none;
        box-shadow: 0 10px 25px rgba(99, 102, 241, 0.2);
        transition: all 0.3s ease;
    }

    .btn-save-premium:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(99, 102, 241, 0.3);
        color: white;
    }

    .order-item-premium {
        padding: 25px;
        border-radius: 25px;
        background: #f8fafc;
        margin-bottom: 20px;
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .order-item-premium:hover {
        background: white;
        border-color: var(--primary);
        transform: translateX(10px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }

    .status-badge-premium {
        padding: 6px 15px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 0.75rem;
        text-transform: uppercase;
    }

    .status-pending { background: #fef9c3; color: #854d0e; }
    .status-processing { background: #dbeafe; color: #1e40af; }
    .status-delivered { background: #dcfce7; color: #166534; }
</style>

<div class="container profile-container">
    <div class="row g-5">
        <!-- Profile Sidebar -->
        <div class="col-lg-4">
            <div class="profile-card-premium" data-aos="fade-right">
                <div class="profile-avatar-wrapper">
                    <div class="profile-avatar-inner shadow-sm">
                        <?php if (!empty($user['avatar'])): ?>
                            <img src="../assets/images/uploads/avatars/<?php echo htmlspecialchars($user['avatar']); ?>" id="avatar-preview-side">
                        <?php else: ?>
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&background=6366f1&color=fff&size=200" id="avatar-preview-side">
                        <?php endif; ?>
                    </div>
                    <label for="avatar-input" class="avatar-edit-badge">
                        <i class="fas fa-camera"></i>
                    </label>
                </div>

                <h2 class="fw-900 mb-1"><?php echo htmlspecialchars($user['name']); ?></h2>
                <p class="text-secondary fw-bold mb-4"><?php echo htmlspecialchars($user['email']); ?></p>
                
                <div class="badge bg-soft-primary text-primary rounded-pill px-4 py-2 fw-800 text-uppercase small mb-5">
                    <?php echo $user['role']; ?> Member
                </div>

                <div class="row g-3 pt-4 border-top">
                    <div class="col-6 border-end">
                        <div class="fw-900 fs-4 text-dark">
                            <?php
                            require_once '../backend/orders.php';
                            $orders = getOrders($user['id']);
                            echo count($orders);
                            ?>
                        </div>
                        <div class="text-secondary small fw-800 text-uppercase letter-spacing-1">Orders</div>
                    </div>
                    <div class="col-6">
                        <div class="fw-900 fs-4 text-dark"><?php echo date('Y', strtotime($user['created_at'])); ?></div>
                        <div class="text-secondary small fw-800 text-uppercase letter-spacing-1">Joined</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Content -->
        <div class="col-lg-8">
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> rounded-4 p-4 border-0 mb-5 shadow-sm d-flex align-items-center gap-3" data-aos="fade-down">
                    <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> fa-lg"></i>
                    <div class="fw-bold"><?php echo htmlspecialchars($message); ?></div>
                </div>
            <?php endif; ?>

            <!-- Personal Info -->
            <div class="section-card-premium" data-aos="fade-up">
                <div class="d-flex align-items-center gap-3 mb-5">
                    <div class="bg-soft-primary p-3 rounded-4 text-primary"><i class="fas fa-user-edit fa-lg"></i></div>
                    <h4 class="fw-900 mb-0">Personal Information</h4>
                </div>

                <form action="profile.php" method="POST" enctype="multipart/form-data">
                    <input type="file" id="avatar-input" name="avatar" class="d-none" onchange="previewAvatar(this)">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label-premium">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-premium" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-premium">Phone Number</label>
                            <input type="tel" name="phone" class="form-control form-control-premium" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="+1 (555) 000-0000">
                        </div>
                        <div class="col-12">
                            <label class="form-label-premium">Shipping Address</label>
                            <textarea name="address" class="form-control form-control-premium" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-12 mt-5">
                            <button type="submit" name="update_profile" class="btn-save-premium">
                                Save Profile Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Security Section -->
            <div class="section-card-premium" data-aos="fade-up">
                <div class="d-flex align-items-center gap-3 mb-5">
                    <div class="bg-soft-warning p-3 rounded-4 text-warning"><i class="fas fa-shield-alt fa-lg"></i></div>
                    <h4 class="fw-900 mb-0">Security & Password</h4>
                </div>

                <form action="profile.php" method="POST">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label-premium">Current Password</label>
                            <input type="password" name="old_password" class="form-control form-control-premium" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-premium">New Password</label>
                            <input type="password" name="new_password" class="form-control form-control-premium" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-premium">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control form-control-premium" required>
                        </div>
                        <div class="col-12 mt-5">
                            <button type="submit" name="change_password" class="btn btn-dark rounded-4 px-5 py-3 fw-800">
                                Update Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Order History -->
            <div class="section-card-premium" data-aos="fade-up">
                <div class="d-flex align-items-center gap-3 mb-5">
                    <div class="bg-soft-success p-3 rounded-4 text-success"><i class="fas fa-box-open fa-lg"></i></div>
                    <h4 class="fw-900 mb-0">Recent Orders</h4>
                </div>

                <?php if (empty($orders)): ?>
                    <div class="text-center py-5 bg-light rounded-4">
                        <div class="fs-1 text-light mb-3"><i class="fas fa-shopping-bag"></i></div>
                        <h6 class="fw-bold text-secondary">No orders found yet</h6>
                        <a href="products.php" class="btn btn-link fw-bold text-primary">Start Shopping</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <div class="order-item-premium d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-900 text-dark mb-1">Order #<?php echo $order['id']; ?></div>
                                <div class="text-secondary small fw-bold"><?php echo date('F d, Y', strtotime($order['created_at'])); ?></div>
                            </div>
                            <div class="text-center">
                                <div class="fw-900 text-dark mb-1">$<?php echo number_format($order['total_price'], 2); ?></div>
                                <span class="status-badge-premium status-<?php echo $order['status']; ?>">
                                    <?php echo $order['status']; ?>
                                </span>
                            </div>
                            <div>
                                <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-white border rounded-pill px-4 fw-bold small">Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatar-preview-side').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?php include 'includes/footer.php'; ?>
