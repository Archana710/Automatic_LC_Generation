<?php
// Test student login functionality
include 'config/database.php';

$username = 'STU001';
$password = 'password';

echo "Testing login for student: $username\n";

// Check credentials
$stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    echo "Login successful!\n";
    echo "User ID: {$user['id']}\n";
    echo "Username: {$user['username']}\n";
    echo "Role: {$user['role']}\n";
    
    // Get student details
    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
    $stmt->execute([$username]);
    $student = $stmt->fetch();
    
    if ($student) {
        echo "\nStudent details:\n";
        echo "Database ID: {$student['id']}\n";
        echo "Student ID: {$student['student_id']}\n";
        echo "Name: {$student['name']}\n";
        
        // Get LC records for this student
        $stmt = $pdo->prepare("SELECT l.*, s.name as student_name FROM lc_records l 
                               JOIN students s ON l.student_id = s.id 
                               WHERE s.student_id = ? 
                               ORDER BY l.created_at DESC");
        $stmt->execute([$username]);
        $lc_records = $stmt->fetchAll();
        
        echo "\nLC Records found: " . count($lc_records) . "\n";
        foreach ($lc_records as $record) {
            echo "- LC Number: {$record['lc_number']}, Status: {$record['status']}\n";
        }
    } else {
        echo "Student record not found!\n";
    }
} else {
    echo "Login failed!\n";
    if ($user) {
        echo "User found but password incorrect\n";
    } else {
        echo "User not found\n";
    }
}
?>