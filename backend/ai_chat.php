<?php
// backend/ai_chat.php
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);
$message = strtolower($input['message'] ?? '');

$responses = [
    'hello' => "Hi there! I'm your Lumina AI Tutor. How can I help you today?",
    'course' => "We offer a variety of courses! You can define your interests in the search bar.",
    'quiz' => "Quizzes help reinforce your learning. You'll find them at the end of modules.",
    'certificate' => "You earn a certificate once you complete 100% of a course.",
    'help' => "I can help with course navigation, finding topics, or general questions."
];

$reply = "I'm not sure about that. Try asking about courses, quizzes, or certificates!";
foreach($responses as $key => $val) {
    if (strpos($message, $key) !== false) {
        $reply = $val;
        break;
    }
}

echo json_encode(['reply' => $reply]);
?>
