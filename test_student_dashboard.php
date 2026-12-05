<?php
// Test student dashboard functionality
include 'config/database.php';

$username = 'STU001';

echo "Testing student dashboard for: $username\n";

// First get the student's actual ID from the students table
$stmt = $pdo->prepare("SELECT id FROM students WHERE student_id = ?");
$stmt->execute([$username]);
$student = $stmt->fetch();

if ($student) {
    $student_db_id = $student['id'];
    echo "Student database ID: $student_db_id\n";
    
    $stmt = $pdo->prepare("SELECT l.*, s.name as student_name FROM lc_records l 
                           JOIN students s ON l.student_id = s.id 
                           WHERE l.student_id = ? 
                           ORDER BY l.created_at DESC");
    $stmt->execute([$student_db_id]);
    $lc_records = $stmt->fetchAll();
    
    echo "LC Records found: " . count($lc_records) . "\n";
    foreach ($lc_records as $record) {
        echo "- LC Number: {$record['lc_number']}, Status: {$record['status']}\n";
    }
} else {
    echo "Student not found!\n";
}
?>