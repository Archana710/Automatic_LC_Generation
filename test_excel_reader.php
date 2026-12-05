<?php
require_once 'utils/ExcelReader.php';

// Test reading the uploaded CSV file
$filePath = 'uploads/6964609849308.csv';

echo "Testing ExcelReader with file: $filePath\n";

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
}
?>