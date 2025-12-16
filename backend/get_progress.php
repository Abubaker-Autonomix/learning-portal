<?php
// backend/get_progress.php
header('Content-Type: application/json');
require_once 'auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Get total modules per course
    $stmt = $pdo->query("SELECT course_id, COUNT(*) as total FROM modules GROUP BY course_id");
    $totals = $stmt->fetchAll(PDO::FETCH_UNIQUE|PDO::FETCH_ASSOC); // course_id => ['total' => X]

    // Get completed modules per course for user
    $stmt = $pdo->prepare("SELECT course_id, COUNT(*) as completed FROM progress WHERE user_id = ? AND is_completed = 1 GROUP BY course_id");
    $stmt->execute([$user_id]);
    $completed = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // course_id => completed count

    $progress = [];
    if($totals) {
        foreach ($totals as $cid => $data) {
            $total = $data['total'];
            $done = $completed[$cid] ?? 0;
            $percent = $total > 0 ? round(($done / $total) * 100) : 0;
            $progress[$cid] = [
                'total' => $total,
                'completed' => $done,
                'percent' => $percent,
                'is_finished' => ($percent == 100)
            ];
        }
    }
    
    echo json_encode($progress);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
