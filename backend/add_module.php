<?php
// backend/add_module.php
header('Content-Type: application/json');
require_once 'auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();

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

// Check if file upload or json body
// Since we have file upload, input will be $_POST and $_FILES
$course_id = $_POST['course_id'] ?? null;
$title = trim($_POST['title'] ?? '');
$video_url = trim($_POST['video_url'] ?? '');
$notes_text = trim($_POST['notes_text'] ?? '');

if (!$course_id || empty($title)) {
    http_response_code(400);
    echo json_encode(['error' => 'Course ID and Title required']);
    exit;
}

$notes_url = null;

// Handle File Upload
if (isset($_FILES['notes_file']) && $_FILES['notes_file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    
    $fileName = time() . '_' . basename($_FILES['notes_file']['name']);
    $uploadFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['notes_file']['tmp_name'], $uploadFile)) {
        $notes_url = 'backend/uploads/' . $fileName; // Relative path for frontend
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'File upload failed']);
        exit;
    }
}

try {
    $stmt = $pdo->prepare("INSERT INTO modules (course_id, title, video_url, notes_text, notes_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$course_id, $title, $video_url, $notes_text, $notes_url]);
    echo json_encode(['success' => true, 'message' => 'Module added']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
