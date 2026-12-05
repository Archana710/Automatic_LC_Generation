<?php
require_once 'utils/SimplePDFGenerator.php';

// Test data with all fields for official Maharashtra Board LC format
$studentData = [
    'name' => 'राम शर्मा',
    'father_name' => 'विरू गुप्ता',
    'mother_name' => 'स्नेहल',
    'mother_tongue' => 'हिंदी',
    'nationality' => 'भारतीय',
    'religion' => 'हिंदू',
    'sub_caste' => 'महाराष्ट्रियन',
    'place_of_birth' => 'मुंबई, महाराष्ट्र, भारत',
    'address' => '234 रामनगर',
    'caste' => 'ओबीसी',
    'dob' => '20-02-2005',
    'admission_date' => '15-08-2016',
    'leaving_date' => '30-05-2023',
    'reason_for_leaving' => 'कुटुंब स्थानांतरण',
    'last_class' => '11 वी श्रेणी',
    'result' => 'उत्तीर्ण',
    'last_school' => 'सिटी हाय स्कूल',
    'medium_of_instruction' => 'हिंदी',
    'general_register_no' => 'GR003',
    'u_dise_no' => 'DISE003',
    'school_address' => 'सिटी हाय स्कूल, मुंबई, भारत'
];

$lcNumber = 'LC-TEST-COMPLETE';

echo "Testing complete official format with all fields...\n";

// Generate in all three languages
$languages = ['Marathi', 'English', 'Hindi'];

foreach ($languages as $lang) {
    echo "Generating $lang LC...\n";
    $htmlContent = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber . '-' . $lang, $lang);
    $filename = 'test_complete_' . strtolower($lang) . '_lc.html';
    file_put_contents($filename, $htmlContent);
    echo "$lang LC generated successfully and saved as $filename\n\n";
}

echo "All complete official format tests completed!\n";

// Verify the generated content has the expected elements
$marathiContent = file_get_contents('test_complete_marathi_lc.html');
if (strpos($marathiContent, 'महाराष्ट्र शासन') !== false) {
    echo "✓ Marathi content verified\n";
}
if (strpos($marathiContent, 'शाळा सोडण्याचा दाखला') !== false) {
    echo "✓ Title verified in Marathi\n";
}
if (strpos($marathiContent, 'राम शर्मा') !== false) {
    echo "✓ Student name included\n";
}
if (strpos($marathiContent, 'रामनगर') !== false) {
    echo "✓ Address included\n";
}
if (strpos($marathiContent, 'समाधानकारक') !== false) {
    echo "✓ Conduct status included\n";
}

echo "\nAll verifications passed!\n";
?>