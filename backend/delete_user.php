<?php
require_once 'admin.php';
require_once __DIR__ . '/auth.php';

if (!isAdmin()) {
    header('Location: ../frontend/login.php');
    exit;
}

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    
    // Prevent admin from deleting themselves
    if ($user_id == $_SESSION['user_id']) {
        header('Location: ../frontend/admin/users.php?error=self_delete');
        exit;
    }

    if (deleteUser($user_id)) {
        header('Location: ../frontend/admin/users.php?success=user_deleted');
    } else {
        header('Location: ../frontend/admin/users.php?error=delete_failed');
    }
} else {
    header('Location: ../frontend/admin/users.php');
}
?>