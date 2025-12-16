<?php
// backend/list_modules.php
header('Content-Type: application/json');
require_once 'auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$course_id = $_GET['course_id'] ?? null;
if (!$course_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Course ID required']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM modules WHERE course_id = ? ORDER BY created_at ASC");
    $stmt->execute([$course_id]);
    $modules = $stmt->fetchAll();
    echo json_encode($modules);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
