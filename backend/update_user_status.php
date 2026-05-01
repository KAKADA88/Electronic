<?php
require_once 'admin.php';
require_once __DIR__ . '/auth.php';

if (!isAdmin()) {
    header('Location: ../frontend/login.php');
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $user_id = $_GET['id'];
    $status = $_GET['status']; // 1 for active, 0 for blocked
    
    // Prevent admin from blocking themselves
    if ($user_id == $_SESSION['user_id'] && $status == 0) {
        header('Location: ../frontend/admin/users.php?error=self_block');
        exit;
    }

    if (updateUserStatus($user_id, $status)) {
        $msg = $status == 1 ? 'user_unblocked' : 'user_blocked';
        header('Location: ../frontend/admin/users.php?success=' . $msg);
    } else {
        header('Location: ../frontend/admin/users.php?error=status_update_failed');
    }
} else {
    header('Location: ../frontend/admin/users.php');
}
?>