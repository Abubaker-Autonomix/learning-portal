<?php
// backend/toggle_bookmark.php
header('Content-Type: application/json');
require_once 'auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit(json_encode(['error' => 'Unauthorized']));
}

$input = json_decode(file_get_contents('php://input'), true);
$course_id = $input['course_id'] ?? null;

if (!$course_id) exit(json_encode(['error' => 'Missing Course ID']));

try {
    $stmt = $pdo->prepare("SELECT id FROM bookmarks WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$_SESSION['user_id'], $course_id]);
    
    if ($stmt->fetch()) {
        $del = $pdo->prepare("DELETE FROM bookmarks WHERE user_id = ? AND course_id = ?");
        $del->execute([$_SESSION['user_id'], $course_id]);
        echo json_encode(['bookmarked' => false]);
    } else {
        $add = $pdo->prepare("INSERT INTO bookmarks (user_id, course_id) VALUES (?, ?)");
        $add->execute([$_SESSION['user_id'], $course_id]);
        echo json_encode(['bookmarked' => true]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
