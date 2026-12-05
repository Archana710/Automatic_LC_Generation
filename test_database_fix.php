<?php
// Test database fix
include 'config/database.php';

try {
    // Check if we can insert a sample LC record
    echo "Testing database connectivity...\n";
    
    // Get a sample student
    $stmt = $pdo->query("SELECT id FROM students LIMIT 1");
    $student = $stmt->fetch();
    
    if ($student) {
        echo "Found student with ID: {$student['id']}\n";
        
        // Insert a sample LC record
        $stmt = $pdo->prepare("INSERT INTO lc_records (student_id, lc_number, status, language) VALUES (?, ?, 'Draft', 'English')");
        $result = $stmt->execute([$student['id'], 'LC-TEST-' . time()]);
        
        if ($result) {
            $lc_id = $pdo->lastInsertId();
            echo "Successfully inserted LC record with ID: $lc_id\n";
            
            // Update status to Pending Student Approval
            $stmt = $pdo->prepare("UPDATE lc_records SET status = 'Pending Student Approval' WHERE id = ?");
            $stmt->execute([$lc_id]);
            
            echo "Updated LC status to Pending Student Approval\n";
        } else {
            echo "Failed to insert LC record\n";
        }
    } else {
        echo "No students found in database\n";
    }
    
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
?>