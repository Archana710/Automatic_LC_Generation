<?php
// Database installation and update script
include 'config/database.php';

try {
    // Add new columns to students table if they don't exist
    $queries = [
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS address TEXT",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS caste VARCHAR(50)",
        
        // Update existing sample users with better passwords
        "UPDATE users SET password = '" . password_hash('password', PASSWORD_DEFAULT) . "' WHERE username = 'admin'",
        "UPDATE users SET password = '" . password_hash('password', PASSWORD_DEFAULT) . "' WHERE username = 'student1'"
    ];
    
    foreach ($queries as $query) {
        $pdo->exec($query);
    }
    
    echo "Database updated successfully!";
    
} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>