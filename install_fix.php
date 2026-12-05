<?php
// Database installation and update script
include 'config/database.php';

try {
    // Add new columns to students table if they don't exist
    $queries = [
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS address TEXT",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS caste VARCHAR(50)",
    ];
    
    foreach ($queries as $query) {
        $pdo->exec($query);
    }
    
    echo "Database structure updated successfully!\n";
    
    // Show current students
    $stmt = $pdo->query("SELECT * FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Current students in database:\n";
    foreach ($students as $student) {
        echo "- ID: {$student['id']}, Student ID: {$student['student_id']}, Name: {$student['name']}\n";
    }
    
    // Show current LC records
    $stmt = $pdo->query("SELECT l.*, s.student_id as student_identifier, s.name as student_name FROM lc_records l JOIN students s ON l.student_id = s.id");
    $lcs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nCurrent LC records:\n";
    foreach ($lcs as $lc) {
        echo "- LC ID: {$lc['id']}, LC Number: {$lc['lc_number']}, Student ID: {$lc['student_identifier']}, Student Name: {$lc['student_name']}\n";
    }
    
} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>