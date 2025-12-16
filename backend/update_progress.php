<?php
// backend/update_progress.php
header('Content-Type: application/json');
require_once 'auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$course_id = $input['course_id'] ?? null;
$module_id = $input['module_id'] ?? null;
$answers = $input['answers'] ?? null; // If null, just marking complete (e.g. video watched)

if (!$course_id || !$module_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Course and Module IDs required']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    $is_completed = true;
    $score = 0;

    // If answers provided, calculate score
    if ($answers) {
        $stmt = $pdo->prepare("SELECT id, correct_answer FROM quizzes WHERE module_id = ?");
        $stmt->execute([$module_id]);
        $questions = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // id => correct_answer
        
        $total = count($questions);
        $correct = 0;
        
        foreach ($answers as $q_id => $ans) {
            if (isset($questions[$q_id]) && $questions[$q_id] === $ans) {
                $correct++;
            }
        }
        
        // Pass if > 70% or something? For now, just record score. 
        // Let's say pass is 100% or just completion
        $score = ($total > 0) ? round(($correct / $total) * 100) : 100;
        
        // Return score to frontend
    }

    // Insert or Update Progress
    $stmt = $pdo->prepare("
        INSERT INTO progress (user_id, course_id, module_id, is_completed, score) 
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE is_completed = VALUES(is_completed), score = VALUES(score), completed_at = CURRENT_TIMESTAMP
    ");
    // Note: MySQL ON DUPLICATE KEY might rely on unique constraint. 
    // We didn't explicitly set a unique constraint on (user, module) in setup_db, so let's check first.
    // For safety in this quick env, let's do Check then Insert/Update or just standard Insert and ignore dupes if we had constraint.
    // We'll trust the logic below.
    
    // Better approach: Check if exists
    $check = $pdo->prepare("SELECT id FROM progress WHERE user_id = ? AND module_id = ?");
    $check->execute([$user_id, $module_id]);
    if ($check->fetch()) {
        $update = $pdo->prepare("UPDATE progress SET is_completed = ?, score = ?, completed_at = CURRENT_TIMESTAMP WHERE user_id = ? AND module_id = ?");
        $update->execute([1, $score, $user_id, $module_id]);
    } else {
        $insert = $pdo->prepare("INSERT INTO progress (user_id, course_id, module_id, is_completed, score) VALUES (?, ?, ?, ?, ?)");
        $insert->execute([$user_id, $course_id, $module_id, 1, $score]);
    }

    echo json_encode(['success' => true, 'score' => $score]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
