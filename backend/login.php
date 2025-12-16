<?php
// backend/login.php
header('Content-Type: application/json');
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Email and password required']);
    exit;
}

if (loginUser($email, $password)) {
    // Session is set in loginUser
    $redirect = ($_SESSION['user_role'] === 'team') ? 'team/dashboard.html' : 'student/dashboard.html';
    echo json_encode(['success' => true, 'redirect' => $redirect]);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid email or password']);
}
?>
