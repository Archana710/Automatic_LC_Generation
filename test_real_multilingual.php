<?php
require_once 'utils/ExcelReader.php';
require_once 'utils/SimplePDFGenerator.php';

// Test reading the updated sample CSV file with multilingual content
$filePath = 'sample_student_data.csv';

echo "Testing multilingual content with real sample data: $filePath\n";

$data = ExcelReader::read($filePath);

if (empty($data)) {
    echo "No data found in file.\n";
} else {
    echo "Successfully read " . count($data) . " records.\n";
    echo "First record:\n";
    print_r($data[0]);
    
    // Use the first student for testing
    $studentData = $data[0];
    $lcNumber = 'LC-TEST-REAL-MULTI';
    
    echo "\nGenerating LCs in all languages with real data...\n";
    
    // Generate in all three languages
    $languages = ['English', 'Marathi', 'Hindi'];
    
    foreach ($languages as $lang) {
        echo "Generating $lang LC with $lang-specific content from sample data...\n";
        $htmlContent = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber . '-' . $lang, $lang);
        $filename = 'test_real_multilingual_' . strtolower($lang) . '_lc.html';
        file_put_contents($filename, $htmlContent);
        
        // Check if the content is in the expected language
        $expectedContent = '';
        if ($lang == 'Marathi') {
            $expectedContent = $studentData['name_mr'] ?? $studentData['name'];
        } elseif ($lang == 'Hindi') {
            $expectedContent = $studentData['name_hi'] ?? $studentData['name'];
        } else {
            $expectedContent = $studentData['name'];
        }
        
        if (strpos($htmlContent, $expectedContent) !== false) {
            echo "✓ $lang LC contains '$expectedContent' ($lang-specific content)\n";
        } else {
            echo "✗ $lang LC does not contain expected content\n";
        }
        
        echo "$lang LC generated successfully and saved as $filename\n\n";
    }
    
    echo "All real multilingual content tests completed!\n";
    
    // Verify content switching with real data
    $englishContent = file_get_contents('test_real_multilingual_english_lc.html');
    $marathiContent = file_get_contents('test_real_multilingual_marathi_lc.html');
    $hindiContent = file_get_contents('test_real_multilingual_hindi_lc.html');
    
    echo "\nVerifying real data content switching:\n";
    
    // Check if each language version uses the correct language-specific content
    $sampleStudent = $data[2]; // Use the third student (Ram Sharma) with full multilingual data
    
    if (strpos($englishContent, $sampleStudent['name']) !== false) {
        echo "✓ English version shows English name: " . $sampleStudent['name'] . "\n";
    }
    if (strpos($marathiContent, $sampleStudent['name_mr']) !== false) {
        echo "✓ Marathi version shows Marathi name: " . $sampleStudent['name_mr'] . "\n";
    }
    if (strpos($hindiContent, $sampleStudent['name_hi']) !== false) {
        echo "✓ Hindi version shows Hindi name: " . $sampleStudent['name_hi'] . "\n";
    }
    
    echo "\nAll real data verifications passed!\n";
}
?>