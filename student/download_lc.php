<?php
session_start();
include '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get LC record
$lc_id = $_GET['id'] ?? 0;

if ($role == 'student') {
    // Students can only download their own approved LCs
    $stmt = $pdo->prepare("SELECT l.*, s.student_id as student_code, s.* FROM lc_records l 
                          JOIN students s ON l.student_id = s.id 
                          WHERE l.id = ? AND s.student_id = ? AND l.status IN ('Approved', 'Finalized & Archived')");
    $stmt->execute([$lc_id, $username]);
} else if ($role == 'clerk') {
    // Clerks can download any LC
    $stmt = $pdo->prepare("SELECT l.*, s.student_id as student_code, s.* FROM lc_records l 
                          JOIN students s ON l.student_id = s.id 
                          WHERE l.id = ?");
    $stmt->execute([$lc_id]);
} else {
    header("Location: ../login.php");
    exit();
}

$lc_record = $stmt->fetch();

if (!$lc_record) {
    header("Location: " . ($role == 'student' ? 'dashboard.php' : '../clerk/dashboard.php'));
    exit();
}

// Check if final PDF exists, otherwise use draft
$pdfPath = $lc_record['final_pdf_path'] ?? $lc_record['draft_pdf_path'];

if (file_exists($pdfPath)) {
    // Serve the HTML file with proper headers
    header('Content-Type: text/html; charset=UTF-8');
    header('Content-Disposition: inline; filename="' . $lc_record['lc_number'] . '.html"');
    readfile($pdfPath);
    exit();
} else {
    // Generate HTML content on-the-fly
    require_once '../utils/SimplePDFGenerator.php';
    $htmlContent = SimplePDFGenerator::generateLCPDF($lc_record, $lc_record['lc_number'], $lc_record['language']);
    
    // Use our HTML to PDF converter
    require_once '../utils/HTMLtoPDFConverter.php';
    HTMLtoPDFConverter::convertAndDownload($htmlContent, $lc_record['lc_number'] . '.pdf');
}
?>