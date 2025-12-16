<?php
// backend/add_quiz.php
header('Content-Type: application/json');
require_once 'auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'team') {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$module_id = $input['module_id'] ?? null;
$question = trim($input['question'] ?? '');
$options = $input['options'] ?? []; // Array of strings
$correct = trim($input['correct_answer'] ?? '');

if (!$module_id || empty($question) || empty($options) || empty($correct)) {
    http_response_code(400);
    echo json_encode(['error' => 'All quiz fields required']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO quizzes (module_id, question, options, correct_answer) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $module_id, 
        $question, 
        json_encode($options), 
        $correct
    ]);
    echo json_encode(['success' => true, 'message' => 'Quiz question added']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
