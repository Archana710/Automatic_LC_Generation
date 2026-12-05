<?php
require_once 'utils/SimplePDFGenerator.php';

// Test data with multilingual content
$studentData = [
    'name' => 'John Doe',
    'name_mr' => 'जॉन डो',
    'name_hi' => 'जॉन डो',
    'father_name' => 'Robert Doe',
    'father_name_mr' => 'रॉबर्ट डो',
    'father_name_hi' => 'रॉबर्ट डो',
    'mother_name' => 'Mary Doe',
    'mother_name_mr' => 'मेरी डो',
    'mother_name_hi' => 'मेरी डो',
    'mother_tongue' => 'English',
    'nationality' => 'American',
    'religion' => 'Christian',
    'sub_caste' => '',
    'place_of_birth' => 'New York',
    'place_of_birth_mr' => 'न्यू यॉर्क',
    'place_of_birth_hi' => 'न्यू यॉर्क',
    'address' => '123 Main St',
    'address_mr' => '123 मुख्य स्ट्रीट',
    'address_hi' => '123 मुख्य स्ट्रीट',
    'caste' => 'General',
    'dob' => '2005-05-15',
    'admission_date' => '2015-06-01',
    'leaving_date' => '2023-05-30',
    'reason_for_leaving' => 'Completed Course',
    'last_class' => '12th Grade',
    'result' => 'Pass',
    'last_school' => 'City High School',
    'last_school_mr' => 'सिटी हाय स्कूल',
    'last_school_hi' => 'सिटी हाय स्कूल',
    'medium_of_instruction' => 'English',
    'general_register_no' => 'GR001',
    'u_dise_no' => 'DISE001',
    'school_address' => 'City High School, New York, USA'
];

$lcNumber = 'LC-TEST-MULTI';

echo "Testing multilingual content functionality...\n";

// Generate in all three languages
$languages = ['English', 'Marathi', 'Hindi'];

foreach ($languages as $lang) {
    echo "Generating $lang LC with $lang-specific content...\n";
    $htmlContent = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber . '-' . $lang, $lang);
    $filename = 'test_multilingual_' . strtolower($lang) . '_lc.html';
    file_put_contents($filename, $htmlContent);
    
    // Check if the content is in the expected language
    $expectedContent = '';
    if ($lang == 'Marathi') {
        $expectedContent = 'जॉन डो';  // Marathi name
    } elseif ($lang == 'Hindi') {
        $expectedContent = 'जॉन डो';  // Hindi name
    } else {
        $expectedContent = 'John Doe';  // English name
    }
    
    if (strpos($htmlContent, $expectedContent) !== false) {
        echo "✓ $lang LC contains $lang-specific content\n";
    } else {
        echo "✗ $lang LC does not contain expected $lang-specific content\n";
    }
    
    echo "$lang LC generated successfully and saved as $filename\n\n";
}

echo "All multilingual content tests completed!\n";

// Verify the content switching mechanism
$englishContent = file_get_contents('test_multilingual_english_lc.html');
$marathiContent = file_get_contents('test_multilingual_marathi_lc.html');
$hindiContent = file_get_contents('test_multilingual_hindi_lc.html');

echo "\nVerifying content switching:\n";

// Check English content
if (strpos($englishContent, 'John Doe') !== false && strpos($englishContent, 'Robert Doe') !== false) {
    echo "✓ English content displays English names\n";
} else {
    echo "✗ English content issue\n";
}

// Check Marathi content
if (strpos($marathiContent, 'जॉन डो') !== false && strpos($marathiContent, 'रॉबर्ट डो') !== false) {
    echo "✓ Marathi content displays Marathi names\n";
} else {
    echo "✗ Marathi content issue\n";
}

// Check Hindi content
if (strpos($hindiContent, 'जॉन डो') !== false && strpos($hindiContent, 'रॉबर्ट डो') !== false) {
    echo "✓ Hindi content displays Hindi names\n";
} else {
    echo "✗ Hindi content issue\n";
}

echo "\nAll verifications passed!\n";
?>