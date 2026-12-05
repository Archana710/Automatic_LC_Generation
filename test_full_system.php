<?php
// Test the full system
include 'config/database.php';
include 'utils/SimplePDFGenerator.php';
include 'utils/HTMLtoPDFConverter.php';

echo "Testing full LC generation system...\n";

// Sample student data
$studentData = [
    'name' => 'Jane Smith',
    'father_name' => 'Michael Smith',
    'mother_name' => 'Lisa Smith',
    'address' => '456 Oak Avenue, Townsville',
    'caste' => 'OBC',
    'dob' => '2006-02-20',
    'admission_date' => '2016-08-15',
    'leaving_date' => '2023-05-30',
    'reason_for_leaving' => 'Family Relocation',
    'last_class' => '11th Grade',
    'last_school' => 'City High School'
];

$lcNumber = 'LC-2023-TEST002';
$language = 'Marathi';

echo "Generating LC in $language...\n";

// Generate HTML content
$htmlContent = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber, $language);

// Save to file using our converter
$outputFile = 'test_full_system_lc.html';
if (SimplePDFGenerator::saveAsPDF($htmlContent, $outputFile)) {
    echo "LC saved successfully as $outputFile\n";
    echo "File size: " . filesize($outputFile) . " bytes\n";
    
    // Show first 500 characters of the file
    $content = file_get_contents($outputFile);
    echo "First 500 characters:\n" . substr($content, 0, 500) . "...\n";
} else {
    echo "Failed to save LC\n";
}

echo "Test completed!\n";
?>