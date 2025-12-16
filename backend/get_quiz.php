<?php
// backend/get_quiz.php
header('Content-Type: application/json');
require_once 'auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$module_id = $_GET['module_id'] ?? null;
if (!$module_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Module ID required']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, module_id, question, options FROM quizzes WHERE module_id = ?");
    $stmt->execute([$module_id]);
    $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Decode options for frontend
    foreach($questions as &$q) {
        $q['options'] = json_decode($q['options']);
    }
    
    echo json_encode($questions);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
