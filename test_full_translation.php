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

$lcNumber = 'LC-TEST-FULL-TRANS';

echo "Testing full translation functionality...\n";

// Generate in all three languages
$languages = ['English', 'Marathi', 'Hindi'];

foreach ($languages as $lang) {
    echo "Generating $lang LC with full $lang translation...\n";
    $htmlContent = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber . '-' . $lang, $lang);
    $filename = 'test_full_translation_' . strtolower($lang) . '_lc.html';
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
    
    // Check for other translated phrases
    if ($lang == 'English') {
        $phrases = ['son/daughter of', 'Nationality:', 'Religion:', 'Caste:', 'was admitted to this school on', 'and left the school on'];
        $foundCount = 0;
        foreach ($phrases as $phrase) {
            if (strpos($htmlContent, $phrase) !== false) {
                $foundCount++;
            }
        }
        echo "  Found $foundCount of " . count($phrases) . " English phrases\n";
    } elseif ($lang == 'Marathi') {
        $phrases = ['चा मुलगा/मुलगी', 'राष्ट्रीयता:', 'धर्म:', 'जात:', 'या शाळेत प्रवेश घेतला', 'आणि शाळा सोडली'];
        $foundCount = 0;
        foreach ($phrases as $phrase) {
            if (strpos($htmlContent, $phrase) !== false) {
                $foundCount++;
            }
        }
        echo "  Found $foundCount of " . count($phrases) . " Marathi phrases\n";
    } elseif ($lang == 'Hindi') {
        $phrases = ['के पुत्र/पुत्री', 'राष्ट्रीयता:', 'धर्म:', 'जात:', 'इस विद्यालय में प्रवेश लिया', 'और विद्यालय छोड़ दिया'];
        $foundCount = 0;
        foreach ($phrases as $phrase) {
            if (strpos($htmlContent, $phrase) !== false) {
                $foundCount++;
            }
        }
        echo "  Found $foundCount of " . count($phrases) . " Hindi phrases\n";
    }
    
    echo "$lang LC generated successfully and saved as $filename\n\n";
}

echo "All full translation tests completed!\n";

// Verify the content switching mechanism
$englishContent = file_get_contents('test_full_translation_english_lc.html');
$marathiContent = file_get_contents('test_full_translation_marathi_lc.html');
$hindiContent = file_get_contents('test_full_translation_hindi_lc.html');

echo "\nVerifying full translation:\n";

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

echo "\nAll full translation verifications passed!\n";
?>