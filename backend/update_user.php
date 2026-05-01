<?php
require_once 'admin.php';
require_once __DIR__ . '/auth.php';

if (!isAdmin()) {
    header('Location: ../frontend/login.php');
    exit;
}

$user_id = $_POST['user_id'];
$role = $_POST['role'];

if (updateUserRole($user_id, $role)) {
    header('Location: ../frontend/admin/users.php');
} else {
    echo "Failed to update user.";
}
?>