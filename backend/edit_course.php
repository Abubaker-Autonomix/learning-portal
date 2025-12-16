<?php
// backend/edit_course.php
header('Content-Type: application/json');
require_once 'auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'team') {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? null;
$title = trim($input['title'] ?? '');
$description = trim($input['description'] ?? '');

if (!$id || empty($title)) {
    http_response_code(400);
    echo json_encode(['error' => 'ID and Title are required']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE courses SET title = ?, description = ? WHERE id = ?");
    $stmt->execute([$title, $description, $id]);
    echo json_encode(['success' => true, 'message' => 'Course updated']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
