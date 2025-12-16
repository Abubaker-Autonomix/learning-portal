<?php
// backend/signup.php
header('Content-Type: application/json');
require_once 'auth.php';

// Handle CORS if needed (for now assume same origin or simple setup)

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON input']);
    exit;
}

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
$role = $input['role'] ?? 'student';

// Basic Validation
if (empty($name) || empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'All fields are required.']);
    exit;
}

if (!in_array($role, ['student', 'team'])) {
     http_response_code(400);
     echo json_encode(['error' => 'Invalid role selected.']);
     exit;
}

// Call helper
$result = registerUser($name, $email, $password, $role);

if ($result === true) {
    echo json_encode(['success' => true, 'message' => 'Registration successful! Please login.']);
} else {
    http_response_code(400);
    echo json_encode(['error' => $result]); // $result contains error message string from auth.php
}
?>
