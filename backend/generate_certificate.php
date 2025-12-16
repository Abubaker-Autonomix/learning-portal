<?php
// backend/generate_certificate.php
require_once 'lib/fpdf.php';
require_once 'auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) die('Unauthorized');

$course_id = $_GET['course_id'] ?? null;
if (!$course_id) die('Course ID required');

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Verify Completion
// (Re-using logic from get_progress implicitly or just checking raw count)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM modules WHERE course_id = ?");
$stmt->execute([$course_id]);
$total = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM progress WHERE user_id = ? AND course_id = ? AND is_completed = 1");
$stmt->execute([$user_id, $course_id]);
$done = $stmt->fetchColumn();

if ($done < $total || $total == 0) {
    die('Course not completed yet.');
}

// Get Course Name
$stmt = $pdo->prepare("SELECT title FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course_name = $stmt->fetchColumn();

// Generate or Get Certificate Code
$stmt = $pdo->prepare("SELECT unique_code, created_at FROM certificates WHERE user_id = ? AND course_id = ?");
$stmt->execute([$user_id, $course_id]);
$cert = $stmt->fetch();

if ($cert) {
    $code = $cert['unique_code'];
    $date = date('F j, Y', strtotime($cert['created_at']));
} else {
    $code = strtoupper(uniqid('CERT-'));
    $stmt = $pdo->prepare("INSERT INTO certificates (user_id, course_id, unique_code) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $course_id, $code]);
    $date = date('F j, Y');
}

// PDF Generation
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Rect(5, 5, 287, 200, 'D'); // Border

$pdf->SetFont('Arial', 'B', 30);
$pdf->Cell(0, 40, 'CERTIFICATE OF COMPLETION', 0, 1, 'C');

$pdf->SetFont('Arial', '', 14);
$pdf->Cell(0, 10, 'This certifies that', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 24);
$pdf->Cell(0, 20, $user_name, 0, 1, 'C');

$pdf->SetFont('Arial', '', 14);
$pdf->Cell(0, 10, 'Has successfully completed the course', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 20);
$pdf->Cell(0, 20, $course_name, 0, 1, 'C');

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 20, 'Date: ' . $date, 0, 1, 'C');
$pdf->Cell(0, 10, 'Certificate ID: ' . $code, 0, 1, 'C');

$pdf->Output('I', 'Certificate.pdf');
?>
