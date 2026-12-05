<?php
// Add student users to the database
include 'config/database.php';

try {
    // Get all students
    $stmt = $pdo->query("SELECT student_id FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $added_count = 0;
    
    foreach ($students as $student_id) {
        // Check if user already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$student_id]);
        $existing_user = $stmt->fetch();
        
        if (!$existing_user) {
            // Create student user account with default password
            $default_password = password_hash('password', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'student')");
            $stmt->execute([$student_id, $default_password]);
            $added_count++;
            echo "Added user: $student_id\n";
        } else {
            echo "User already exists: $student_id\n";
        }
    }
    
    echo "Successfully added $added_count student users.\n";
    
} catch (PDOException $e) {
    echo "Error adding student users: " . $e->getMessage();
}
?>