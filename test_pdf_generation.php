<?php
// Test PDF generation
include 'utils/SimplePDFGenerator.php';

// Sample student data
$studentData = [
    'name' => 'John Doe',
    'father_name' => 'Robert Doe',
    'mother_name' => 'Mary Doe',
    'address' => '123 Main Street, Cityville',
    'caste' => 'General',
    'dob' => '2005-05-15',
    'admission_date' => '2015-06-01',
    'leaving_date' => '2023-05-30',
    'reason_for_leaving' => 'Completed Course',
    'last_class' => '12th Grade',
    'last_school' => 'City High School'
];

$lcNumber = 'LC-2023-TEST001';

// Generate HTML for each language
$languages = ['English', 'Hindi', 'Marathi'];

foreach ($languages as $language) {
    echo "Generating $language LC...\n";
    
    $htmlContent = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber, $language);
    
    // Save to file
    $filename = "test_lc_$language.html";
    file_put_contents($filename, $htmlContent);
    
    echo "Saved $filename\n";
}

echo "Test files generated successfully!\n";
echo "You can open these HTML files in your browser to view the LCs.\n";
?>