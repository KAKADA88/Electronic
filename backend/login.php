<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if (login($email, $password)) {
        header('Location: ../frontend/index.php');
        exit;
    } else {
        echo "Invalid credentials.";
    }
}
?>