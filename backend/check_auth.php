<?php
// backend/check_auth.php
header('Content-Type: application/json');
require_once 'config.php';

// Only check session
if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'authenticated' => true,
        'role' => $_SESSION['user_role'],
        'name' => $_SESSION['user_name']
    ]);
} else {
    http_response_code(401);
    echo json_encode(['authenticated' => false]);
}
?>
