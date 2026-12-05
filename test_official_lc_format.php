<?php
require_once 'utils/SimplePDFGenerator.php';

// Test data for official Maharashtra Board LC format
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

$lcNumber = 'LC-TEST-OFFICIAL';

echo "Generating Official Maharashtra Board LC in Marathi...\n";

$htmlContent = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber, 'Marathi');

// Save to a test file
file_put_contents('test_official_marathi_lc.html', $htmlContent);

echo "Official Marathi LC generated successfully!\n";
echo "Saved to test_official_marathi_lc.html\n";

// Also test English and Hindi
echo "\nGenerating Official LC in English...\n";
$htmlContentEng = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber, 'English');
file_put_contents('test_official_english_lc.html', $htmlContentEng);
echo "Official English LC generated successfully!\n";

echo "\nGenerating Official LC in Hindi...\n";
$htmlContentHin = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber, 'Hindi');
file_put_contents('test_official_hindi_lc.html', $htmlContentHin);
echo "Official Hindi LC generated successfully!\n";

echo "\nAll official format tests completed!\n";
?>