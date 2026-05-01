<?php
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'count' => 0]);
    exit;
}

$user_id = getCurrentUser();
$count = getCartCount($user_id);

echo json_encode(['success' => true, 'count' => $count]);
?>