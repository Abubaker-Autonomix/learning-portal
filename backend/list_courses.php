<?php
// backend/list_courses.php
header('Content-Type: application/json');
require_once 'auth.php'; // Ensures session logic is available (doesn't force login by itself unless we call requireLogin)

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT c.*, u.name as instructor_name FROM courses c JOIN users u ON c.created_by = u.id ORDER BY c.created_at DESC");
    $stmt->execute();
    $courses = $stmt->fetchAll();
    echo json_encode($courses);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
