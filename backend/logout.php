<?php
require_once __DIR__ . '/auth.php';
logout();
header('Location: ../frontend/index.php');
exit;
?>