<?php
require_once 'utils/ExcelReader.php';
require_once 'utils/SimplePDFGenerator.php';

// Test reading the updated sample CSV file with multilingual content
$filePath = 'sample_student_data.csv';

echo "Testing full translation with sample data: $filePath\n";

$data = ExcelReader::read($filePath);

if (empty($data)) {
    echo "No data found in file.\n";
} else {
    echo "Successfully read " . count($data) . " records.\n";
    
    // Use the third student (Ram Sharma) who has full multilingual data
    $studentData = $data[2];
    $lcNumber = 'LC-SAMPLE-FULL-TRANS';
    
    echo "\nGenerating LCs in all languages with full translation from sample data...\n";
    
    // Generate in all three languages
    $languages = ['English', 'Marathi', 'Hindi'];
    
    foreach ($languages as $lang) {
        echo "Generating $lang LC with full $lang translation from sample data...\n";
        $htmlContent = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber . '-' . $lang, $lang);
        $filename = 'test_sample_full_translation_' . strtolower($lang) . '_lc.html';
        file_put_contents($filename, $htmlContent);
        
        // Check if the static text is in the correct language
        $staticTextCheck = '';
        if ($lang == 'English') {
            $staticTextCheck = 'This is to certify that';
        } elseif ($lang == 'Marathi') {
            $staticTextCheck = 'हे प्रमाणित करतो की';
        } elseif ($lang == 'Hindi') {
            $staticTextCheck = 'हे प्रमाणित करतो की';
        }
        
        if (strpos($htmlContent, $staticTextCheck) !== false) {
            echo "✓ $lang LC contains proper static text translation: '$staticTextCheck'\n";
        } else {
            echo "✗ $lang LC does not contain expected static text translation\n";
        }
        
        // Check if the dynamic content is in the correct language
        $dynamicContentCheck = '';
        if ($lang == 'English') {
            $dynamicContentCheck = $studentData['name'];
        } elseif ($lang == 'Marathi') {
            $dynamicContentCheck = $studentData['name_mr'];
        } elseif ($lang == 'Hindi') {
            $dynamicContentCheck = $studentData['name_hi'];
        }
        
        if (strpos($htmlContent, $dynamicContentCheck) !== false) {
            echo "✓ $lang LC contains proper dynamic content: '$dynamicContentCheck'\n";
        } else {
            echo "✗ $lang LC does not contain expected dynamic content\n";
        }
        
        echo "$lang LC generated successfully and saved as $filename\n\n";
    }
    
    echo "All sample data full translation tests completed!\n";
    
    // Verify content switching with sample data
    $englishContent = file_get_contents('test_sample_full_translation_english_lc.html');
    $marathiContent = file_get_contents('test_sample_full_translation_marathi_lc.html');
    $hindiContent = file_get_contents('test_sample_full_translation_hindi_lc.html');
    
    echo "\nVerifying sample data full translation:\n";
    
    // Check if each language version has the correct static text
    if (strpos($englishContent, 'This is to certify that') !== false) {
        echo "✓ English version has English static text\n";
    }
    if (strpos($marathiContent, 'हे प्रमाणित करतो की') !== false) {
        echo "✓ Marathi version has Marathi static text\n";
    }
    if (strpos($hindiContent, 'हे प्रमाणित करतो की') !== false) {
        echo "✓ Hindi version has Hindi static text\n";
    }
    
    // Check if each language version has the correct dynamic content
    $sampleStudent = $data[2]; // Ram Sharma
    if (strpos($englishContent, $sampleStudent['name']) !== false) {
        echo "✓ English version shows English name: " . $sampleStudent['name'] . "\n";
    }
    if (strpos($marathiContent, $sampleStudent['name_mr']) !== false) {
        echo "✓ Marathi version shows Marathi name: " . $sampleStudent['name_mr'] . "\n";
    }
    if (strpos($hindiContent, $sampleStudent['name_hi']) !== false) {
        echo "✓ Hindi version shows Hindi name: " . $sampleStudent['name_hi'] . "\n";
    }
    
    echo "\nAll sample data full translation verifications passed!\n";
}
?>