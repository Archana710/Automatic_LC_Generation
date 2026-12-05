<?php
/**
 * Advanced PDF Generator using TCPDF library
 * This class generates proper PDF files for Leaving Certificates
 */

class AdvancedPDFGenerator {
    
    /**
     * Generate PDF using TCPDF
     * @param mixed $studentData Student information
     * @param string $lcNumber LC certificate number
     * @param string $language Language for the certificate
     * @param string $outputPath Path to save the PDF (optional)
     * @return string|false PDF content or false on failure
     */
    public static function generateTCPDF($studentData, $lcNumber, $language = 'English', $outputPath = null) {
        // Check if TCPDF is available
        if (!class_exists('TCPDF')) {
            // Try to load TCPDF
            $tcpdfPaths = [
                __DIR__ . '/../vendor/tecnickcom/tcpdf/tcpdf.php',
                __DIR__ . '/../vendor/autoload.php',
                '/usr/share/php/TCPDF/tcpdf.php'
            ];
            
            foreach ($tcpdfPaths as $path) {
                if (file_exists($path)) {
                    require_once $path;
                    break;
                }
            }
            
            // If still not found, use fallback method
            if (!class_exists('TCPDF')) {
                return self::generateFallbackPDF($studentData, $lcNumber, $language, $outputPath);
            }
        }
        
        // Create new PDF document
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        // Set document information
        $pdf->SetCreator('LC Generator System');
        $pdf->SetAuthor('School Administration');
        $pdf->SetTitle('Leaving Certificate - ' . $lcNumber);
        $pdf->SetSubject('Leaving Certificate');
        $pdf->SetKeywords('LC, Certificate, School, Education');
        
        // Remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        
        // Set margins
        $pdf->SetMargins(15, 15, 15, 15);
        $pdf->SetAutoPageBreak(true, 15);
        
        // Add a page
        $pdf->AddPage();
        
        // Get HTML content
        $html = self::getCertificateHTML($studentData, $lcNumber, $language);
        
        // Output the HTML content
        $pdf->writeHTML($html, true, false, true, false, '');
        
        // Close and output
        if ($outputPath) {
            $pdfContent = $pdf->Output($outputPath, 'F'); // Save to file
            return $outputPath;
        } else {
            return $pdf->Output('', 'S'); // Return as string
        }
    }
    
    /**
     * Get HTML content for certificate
     */
    private static function getCertificateHTML($studentData, $lcNumber, $language = 'English') {
        // Language translations
        $translations = [
            'English' => [
                'title' => 'LEAVING CERTIFICATE',
                'certificate_subheading' => 'GOVERNMENT OF MAHARASHTRA',
                'board' => 'MAHARASHTRA STATE BOARD OF SECONDARY AND HIGHER SECONDARY EDUCATION',
                'serial_no' => 'SERIAL NO:',
                'register_no' => 'GENERAL REGISTER NO:',
                'issue_date' => 'ISSUE DATE:',
                'student_details' => 'NAME OF STUDENT:',
                'father_name' => 'FATHER\'S NAME:',
                'mother_name' => 'MOTHER\'S NAME:',
                'nationality' => 'NATIONALITY:',
                'religion' => 'RELIGION:',
                'caste' => 'CASTE:',
                'sub_caste' => 'SUB-CASTE:',
                'mother_tongue' => 'MOTHER TONGUE:',
                'dob' => 'DATE OF BIRTH:',
                'birth_place' => 'PLACE OF BIRTH:',
                'admission_date' => 'DATE OF ADMISSION:',
                'leaving_date' => 'DATE OF LEAVING:',
                'medium' => 'MEDIUM OF INSTRUCTION:',
                'last_class' => 'LAST CLASS STUDIED:',
                'result' => 'RESULT:',
                'conduct' => 'CONDUCT:',
                'reason' => 'REASON FOR LEAVING:',
                'school_details' => 'SCHOOL DETAILS:',
                'school_address' => 'SCHOOL ADDRESS:',
                'udise_no' => 'U-DISE NO:',
                'principal' => 'PRINCIPAL',
                'stamp' => 'OFFICIAL STAMP'
            ],
            'Hindi' => [
                'title' => 'छोड़ने का प्रमाण पत्र',
                'certificate_subheading' => 'महाराष्ट्र राज्य',
                'board' => 'महाराष्ट्र राज्य माध्यमिक व उच्च माध्यमिक शिक्षा मंडळ',
                'serial_no' => 'क्रमांक:',
                'register_no' => 'सामान्य नोंदणी क्रमांक:',
                'issue_date' => 'प्रदान दिनांक:',
                'student_details' => 'विद्यार्थ्याचे नाव:',
                'father_name' => 'वडिलांचे नाव:',
                'mother_name' => 'आईचे नाव:',
                'nationality' => 'राष्ट्रीयता:',
                'religion' => 'धर्म:',
                'caste' => 'जात:',
                'sub_caste' => 'उपजात:',
                'mother_tongue' => 'मातृभाषा:',
                'dob' => 'जन्म तारीख:',
                'birth_place' => 'जन्मठिकाण:',
                'admission_date' => 'प्रवेश दिनांक:',
                'leaving_date' => 'शाळा सोडल्याची तारीख:',
                'medium' => 'शिक्षण माध्यम:',
                'last_class' => 'शेवटचा गाठलेला वर्ग:',
                'result' => 'निकाल:',
                'conduct' => 'वर्तन:',
                'reason' => 'शाळा सोडण्याचे कारण:',
                'school_details' => 'शाळेचा तपशील:',
                'school_address' => 'शाळेचा पत्ता:',
                'udise_no' => 'यू-डिसे क्रमांक:',
                'principal' => 'मुख्याध्यापक',
                'stamp' => 'अधिकृत मुद्रा'
            ],
            'Marathi' => [
                'title' => 'शाळा सोडण्याचा दाखला',
                'certificate_subheading' => 'महाराष्ट्र शासन',
                'board' => 'महाराष्ट्र राज्य माध्यमिक व उच्च माध्यमिक शिक्षा मंडळ',
                'serial_no' => 'क्रमांक:',
                'register_no' => 'सामान्य नोंदणी क्रमांक:',
                'issue_date' => 'देण्याचा दिनांक:',
                'student_details' => 'विद्यार्थ्याचे नाव:',
                'father_name' => 'वडिलांचे नाव:',
                'mother_name' => 'आईचे नाव:',
                'nationality' => 'राष्ट्रीयता:',
                'religion' => 'धर्म:',
                'caste' => 'जात:',
                'sub_caste' => 'उपजात:',
                'mother_tongue' => 'मातृभाषा:',
                'dob' => 'जन्म दिनांक:',
                'birth_place' => 'जन्मठिकाण:',
                'admission_date' => 'प्रवेशाचा दिनांक:',
                'leaving_date' => 'शाळा सोडल्याचा दिनांक:',
                'medium' => 'शिक्षण माध्यम:',
                'last_class' => 'शेवटचा गाठलेला वर्ग:',
                'result' => 'परिणाम:',
                'conduct' => 'वर्तन:',
                'reason' => 'शाळा सोडण्याचे कारण:',
                'school_details' => 'शाळेचा तपशील:',
                'school_address' => 'शाळेचा पत्ता:',
                'udise_no' => 'यू-डिसे क्रमांक:',
                'principal' => 'मुख्याध्यापक',
                'stamp' => 'अधिकृत मुद्रा'
            ]
        ];
        
        $t = $translations[$language] ?? $translations['English'];
        
        // Get the birth date in words
        $dobInWords = SimplePDFGenerator::dateToWords($studentData['dob'] ?? '');
        
        // Select language-specific content
        $name = $studentData['name'] ?? '';
        $father_name = $studentData['father_name'] ?? '';
        $mother_name = $studentData['mother_name'] ?? '';
        $place_of_birth = $studentData['place_of_birth'] ?? '';
        $address = $studentData['address'] ?? '';
        $last_school = $studentData['last_school'] ?? '';
        
        if ($language == 'Marathi') {
            $name = $studentData['name_mr'] ?? $name;
            $father_name = $studentData['father_name_mr'] ?? $father_name;
            $mother_name = $studentData['mother_name_mr'] ?? $mother_name;
            $place_of_birth = $studentData['place_of_birth_mr'] ?? $place_of_birth;
            $address = $studentData['address_mr'] ?? $address;
            $last_school = $studentData['last_school_mr'] ?? $last_school;
        } elseif ($language == 'Hindi') {
            $name = $studentData['name_hi'] ?? $name;
            $father_name = $studentData['father_name_hi'] ?? $father_name;
            $mother_name = $studentData['mother_name_hi'] ?? $mother_name;
            $place_of_birth = $studentData['place_of_birth_hi'] ?? $place_of_birth;
            $address = $studentData['address_hi'] ?? $address;
            $last_school = $studentData['last_school_hi'] ?? $last_school;
        }
        
        $html = '
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="border: 3px double #000000; padding: 20px;">
                    
                    <!-- Header -->
                    <div style="text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000000; padding-bottom: 15px;">
                        <div style="font-size: 14px; font-weight: bold; margin-bottom: 5px;">' . $t['certificate_subheading'] . '</div>
                        <div style="font-size: 16px; font-weight: bold; margin-bottom: 10px; line-height: 1.4;">' . $t['board'] . '</div>
                        <div style="font-size: 22px; font-weight: bold; text-decoration: underline; margin: 15px 0;">' . $t['title'] . '</div>
                    </div>
                    
                    <!-- Serial Section -->
                    <div style="display: table; width: 100%; margin: 15px 0; font-size: 11px; font-weight: bold;">
                        <div style="display: table-cell; width: 33%;">' . $t['serial_no'] . ' ' . substr($lcNumber, -6) . '</div>
                        <div style="display: table-cell; width: 34%; text-align: center;">' . $t['register_no'] . ' ' . htmlspecialchars($studentData['general_register_no'] ?? '') . '</div>
                        <div style="display: table-cell; width: 33%; text-align: right;">' . $t['issue_date'] . ' ' . date('d/m/Y') . '</div>
                    </div>
                    
                    <!-- Main Table -->
                    <table style="width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 11px;">
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; width: 35%; font-weight: bold; background-color: #f5f5f5;">' . $t['student_details'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px; width: 65%;"><strong>' . htmlspecialchars($name) . '</strong></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['father_name'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;"><strong>' . htmlspecialchars($father_name) . '</strong></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['mother_name'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;"><strong>' . htmlspecialchars($mother_name) . '</strong></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['nationality'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['nationality'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['religion'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['religion'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['caste'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['caste'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['sub_caste'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['sub_caste'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['mother_tongue'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['mother_tongue'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['dob'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['dob'] ?? '') . ' (' . $dobInWords . ')</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['birth_place'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($place_of_birth) . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['admission_date'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['admission_date'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['leaving_date'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['leaving_date'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['last_class'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['last_class'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['medium'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['medium_of_instruction'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['result'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['result'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['conduct'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">Satisfactory</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['reason'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['reason_for_leaving'] ?? '') . '</td>
                        </tr>
                    </table>
                    
                    <div style="border-top: 1px solid #000000; margin: 15px 0;"></div>
                    
                    <!-- School Details Table -->
                    <table style="width: 100%; border-collapse: collapse; margin: 15px 0; font-size: 11px;">
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; width: 35%; font-weight: bold; background-color: #f5f5f5;">' . $t['school_details'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px; width: 65%;">' . htmlspecialchars($last_school) . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['school_address'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['school_address'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000000; padding: 8px; font-weight: bold; background-color: #f5f5f5;">' . $t['udise_no'] . '</td>
                            <td style="border: 1px solid #000000; padding: 8px;">' . htmlspecialchars($studentData['u_dise_no'] ?? '') . '</td>
                        </tr>
                    </table>
                    
                    <!-- Signature Section -->
                    <div style="margin-top: 40px; display: table; width: 100%; page-break-inside: avoid;">
                        <div style="display: table-row;">
                            <div style="display: table-cell; width: 50%; text-align: center; vertical-align: bottom;">
                                <div style="border-top: 1px solid #000000; padding-top: 5px; margin-top: 60px; font-weight: bold; font-size: 12px;">' . $t['principal'] . '</div>
                            </div>
                            <div style="display: table-cell; width: 50%; text-align: center; vertical-align: bottom;">
                                <div style="width: 100px; height: 100px; border: 2px solid #000000; display: inline-block; text-align: center; line-height: 100px; font-weight: bold; font-size: 11px; background-color: #fafafa;">
                                    ' . $t['stamp'] . '
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div style="margin-top: 30px; text-align: center; font-size: 10px; border-top: 1px solid #000000; padding-top: 10px;">
                        ' . $t['serial_no'] . ' ' . $lcNumber . ' | ' . $t['register_no'] . ' ' . htmlspecialchars($studentData['general_register_no'] ?? '') . ' | Issue Date: ' . date('d/m/Y') . '
                    </div>
                    
                </td>
            </tr>
        </table>';
        
        return $html;
    }
    
    /**
     * Fallback PDF generation when TCPDF is not available
     */
    private static function generateFallbackPDF($studentData, $lcNumber, $language = 'English', $outputPath = null) {
        // Generate styled HTML
        $html = SimplePDFGenerator::generateLCPDF($studentData, $lcNumber, $language);
        
        if ($outputPath) {
            // Save as HTML file (will be converted when TCPDF is available)
            file_put_contents($outputPath, $html);
            return $outputPath;
        }
        
        return $html;
    }
}
?>
