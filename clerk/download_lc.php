<?php
session_start();
include '../config/database.php';

// Check if user is logged in and is a clerk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'clerk') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get LC record
$lc_id = $_GET['id'] ?? 0;

// Clerks can download any LC - get the full record
$stmt = $pdo->prepare("SELECT l.*, s.student_id as student_code, s.* FROM lc_records l 
                      JOIN students s ON l.student_id = s.id 
                      WHERE l.id = ?");
$stmt->execute([$lc_id]);
$lc_record = $stmt->fetch();

if (!$lc_record) {
    header("Location: dashboard.php");
    exit();
}

// Check if final PDF exists, otherwise use draft
$pdfPath = null;
if (!empty($lc_record['final_pdf_path'])) {
    $pdfPath = '../' . $lc_record['final_pdf_path'];
} elseif (!empty($lc_record['draft_pdf_path'])) {
    $pdfPath = '../' . $lc_record['draft_pdf_path'];
}

if ($pdfPath && file_exists($pdfPath)) {
    // Serve the HTML file with proper headers
    header('Content-Type: text/html; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $lc_record['lc_number'] . '.html"');
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');
    readfile($pdfPath);
    exit();
} else {
    // Generate HTML content on-the-fly
    require_once '../utils/SimplePDFGenerator.php';
    $htmlContent = SimplePDFGenerator::generateLCPDF($lc_record, $lc_record['lc_number'], $lc_record['language']);
    
    // Use our HTML to PDF converter
    require_once '../utils/HTMLtoPDFConverter.php';
    HTMLtoPDFConverter::convertAndDownload($htmlContent, $lc_record['lc_number'] . '.html');
}
?>