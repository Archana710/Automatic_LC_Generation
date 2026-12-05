<?php
/**
 * Download PDF File
 * This script handles downloading of generated PDF files
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get the file path from query parameter
$filePath = $_GET['file'] ?? '';

if (empty($filePath)) {
    die('Error: No file specified');
}

// Security: Ensure the path doesn't contain directory traversal
$basePath = realpath(__DIR__ . '/..');
$fullPath = realpath($filePath);

if ($fullPath === false || strpos($fullPath, $basePath) !== 0) {
    die('Error: Invalid file path');
}

if (!file_exists($fullPath)) {
    die('Error: File not found');
}

// Get file info
$pathInfo = pathinfo($fullPath);
$filename = $pathInfo['basename'];

// Set headers for download
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($fullPath));
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

// Read and output the file
readfile($fullPath);
exit();
?>
