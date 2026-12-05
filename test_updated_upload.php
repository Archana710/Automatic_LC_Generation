<?php
require_once 'utils/ExcelReader.php';

// Test reading the updated sample CSV file
$filePath = 'sample_student_data.csv';

echo "Testing updated ExcelReader with new fields: $filePath\n";

$data = ExcelReader::read($filePath);

if (empty($data)) {
    echo "No data found in file.\n";
} else {
    echo "Successfully read " . count($data) . " records.\n";
    echo "First record:\n";
    print_r($data[0]);
    
    echo "\nValidating data...\n";
    $validation = ExcelReader::validateData($data);
    echo "Valid records: " . count($validation['valid']) . "\n";
    echo "Records with errors: " . count($validation['errors']) . "\n";
    
    if (!empty($validation['errors'])) {
        echo "Errors found:\n";
        foreach ($validation['errors'] as $index => $errors) {
            echo "Row " . ($index+1) . ": " . implode(", ", $errors) . "\n";
        }
    } else {
        echo "All records passed validation!\n";
    }
    
    // Show available fields
    echo "\nAvailable fields in first record:\n";
    foreach (array_keys($data[0]) as $field) {
        echo "- $field\n";
    }
}
?>