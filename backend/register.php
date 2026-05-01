<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if (register($name, $email, $password)) {
        header('Location: ../frontend/login.php');
        exit;
    } else {
        echo "Registration failed.";
    }
}
?>