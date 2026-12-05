<?php
require_once 'utils/SimplePDFGenerator.php';

// Test data for Marathi LC
$studentData = [
    'name' => 'राम शर्मा',
    'father_name' => 'विरू गुप्ता',
    'mother_name' => 'स्नेहल',
    'address' => '234 रामनगर',
    'caste' => 'ओबीसी',
    'dob' => '20-02-2005',
    'admission_date' => '15-08-2016',
    'leaving_date' => '30-05-2023',
    'reason_for_leaving' => 'कुटुंब स्थानांतरण',
    'last_class' => '11 वी श्रेणी',
    'last_school' => 'सिटी हाय स्कूल'
];

$lcNumber = 'LC-TEST-MARATHI';

echo "Generating Marathi LC...\n";

$htmlContent = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber, 'Marathi');

// Save to a test file
file_put_contents('test_marathi_lc.html', $htmlContent);

echo "Marathi LC generated successfully!\n";
echo "Saved to test_marathi_lc.html\n";

// Also test English and Hindi
echo "\nGenerating English LC...\n";
$htmlContentEng = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber, 'English');
file_put_contents('test_english_lc.html', $htmlContentEng);
echo "English LC generated successfully!\n";

echo "\nGenerating Hindi LC...\n";
$htmlContentHin = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber, 'Hindi');
file_put_contents('test_hindi_lc.html', $htmlContentHin);
echo "Hindi LC generated successfully!\n";

echo "\nAll tests completed!\n";
?>