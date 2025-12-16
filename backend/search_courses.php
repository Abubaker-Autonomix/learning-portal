<?php
// backend/search_courses.php
header('Content-Type: application/json');
require_once 'auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
$user_id = $_SESSION['user_id'] ?? 0; // 0 if not logged in

$query = $_GET['q'] ?? '';

try {
    $sql = "SELECT c.*, u.name as instructor_name, 
            (SELECT COUNT(*) FROM bookmarks b WHERE b.course_id = c.id AND b.user_id = ?) as is_bookmarked
            FROM courses c 
            JOIN users u ON c.created_by = u.id 
            WHERE c.title LIKE ? OR c.description LIKE ?";
            
    $stmt = $pdo->prepare($sql);
    $term = "%$query%";
    $stmt->execute([$user_id, $term, $term]);
    
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
