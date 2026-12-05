<?php
class SimplePDFGenerator {
    public static function generateLCPDF($studentData, $lcNumber, $language = 'English') {
        // Language translations for the official format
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
                'dob_in_words' => 'DATE OF BIRTH (IN WORDS):',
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
                'signature' => 'SIGNATURE',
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
                'dob_in_words' => 'जन्म तारीख (अक्षरात):',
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
                'signature' => 'सही',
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
                'dob_in_words' => 'जन्म दिनांक (अक्षरात):',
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
                'signature' => 'सही',
                'stamp' => 'अधिकृत मुद्रा'
            ]
        ];
        
        $t = $translations[$language] ?? $translations['English'];
        
        // Get the birth date in words
        $dobInWords = self::dateToWords($studentData['dob'] ?? '');
        
        // Select language-specific content based on selected language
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
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>' . $t['title'] . '</title>
            <style>
                body {
                    font-family: "Times New Roman", Times, serif;
                    margin: 0;
                    padding: 40px;
                    background-color: #ffffff;
                    min-height: 297mm;
                    position: relative;
                }
                
                .main-border {
                    border: 3px double #000000;
                    padding: 30px;
                    height: 100%;
                    position: relative;
                }
                
                .certificate-header {
                    text-align: center;
                    margin-bottom: 30px;
                    padding-bottom: 20px;
                    border-bottom: 2px solid #000000;
                }
                
                .govt-header {
                    font-size: 16px;
                    font-weight: bold;
                    margin-bottom: 8px;
                    letter-spacing: 1px;
                }
                
                .board-name {
                    font-size: 18px;
                    font-weight: bold;
                    margin-bottom: 15px;
                    line-height: 1.4;
                }
                
                .certificate-title {
                    font-size: 28px;
                    font-weight: bold;
                    text-decoration: underline;
                    margin: 20px 0;
                    letter-spacing: 2px;
                }
                
                .serial-section {
                    display: flex;
                    justify-content: space-between;
                    margin: 25px 0;
                    font-size: 14px;
                    font-weight: bold;
                }
                
                .official-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 30px 0;
                    font-size: 14px;
                }
                
                .official-table th, .official-table td {
                    border: 1px solid #000000;
                    padding: 10px 12px;
                    vertical-align: middle;
                }
                
                .official-table th {
                    background-color: #f5f5f5;
                    font-weight: bold;
                    text-align: left;
                    width: 35%;
                    font-size: 13px;
                }
                
                .official-table td {
                    width: 65%;
                    font-size: 14px;
                }
                
                .signature-section {
                    margin-top: 60px;
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-end;
                    page-break-inside: avoid;
                }
                
                .signature-block {
                    text-align: center;
                    width: 35%;
                }
                
                .signature-line {
                    border-top: 1px solid #000000;
                    padding-top: 10px;
                    margin-top: 80px;
                    font-weight: bold;
                    font-size: 14px;
                }
                
                .stamp-area {
                    width: 120px;
                    height: 120px;
                    border: 2px solid #000000;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 13px;
                    font-weight: bold;
                    margin: 0 auto;
                    background-color: #fafafa;
                }
                
                .footer-info {
                    margin-top: 50px;
                    text-align: center;
                    font-size: 12px;
                    border-top: 1px solid #000000;
                    padding-top: 15px;
                }
                
                .section-divider {
                    border-top: 1px solid #000000;
                    margin: 25px 0;
                }
                
                strong {
                    font-weight: bold;
                }
                
                @media print {
                    body {
                        margin: 0;
                        padding: 0;
                    }
                    
                    .main-border {
                        border: 3px double #000000;
                    }
                }
            </style>
        </head>
        <body>
            <div class="main-border">
                <div class="certificate-header">
                    <div class="govt-header">' . $t['certificate_subheading'] . '</div>
                    <div class="board-name">' . $t['board'] . '</div>
                    <div class="certificate-title">' . $t['title'] . '</div>
                </div>
                
                <div class="serial-section">
                    <div>' . $t['serial_no'] . ' ' . substr($lcNumber, -6) . '</div>
                    <div>' . $t['register_no'] . ' ' . htmlspecialchars($studentData['general_register_no'] ?? '') . '</div>
                    <div>' . $t['issue_date'] . ' ' . date('d/m/Y') . '</div>
                </div>
                
                <table class="official-table">
                    <tr>
                        <th>' . $t['student_details'] . '</th>
                        <td><strong>' . htmlspecialchars($name) . '</strong></td>
                    </tr>
                    <tr>
                        <th>' . $t['father_name'] . '</th>
                        <td><strong>' . htmlspecialchars($father_name) . '</strong></td>
                    </tr>
                    <tr>
                        <th>' . $t['mother_name'] . '</th>
                        <td><strong>' . htmlspecialchars($mother_name) . '</strong></td>
                    </tr>
                    <tr>
                        <th>' . $t['nationality'] . '</th>
                        <td>' . htmlspecialchars($studentData['nationality'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['religion'] . '</th>
                        <td>' . htmlspecialchars($studentData['religion'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['caste'] . '</th>
                        <td>' . htmlspecialchars($studentData['caste'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['sub_caste'] . '</th>
                        <td>' . htmlspecialchars($studentData['sub_caste'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['mother_tongue'] . '</th>
                        <td>' . htmlspecialchars($studentData['mother_tongue'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['dob'] . '</th>
                        <td>' . htmlspecialchars($studentData['dob'] ?? '') . ' (' . $dobInWords . ')</td>
                    </tr>
                    <tr>
                        <th>' . $t['birth_place'] . '</th>
                        <td>' . htmlspecialchars($place_of_birth) . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['admission_date'] . '</th>
                        <td>' . htmlspecialchars($studentData['admission_date'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['leaving_date'] . '</th>
                        <td>' . htmlspecialchars($studentData['leaving_date'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['last_class'] . '</th>
                        <td>' . htmlspecialchars($studentData['last_class'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['medium'] . '</th>
                        <td>' . htmlspecialchars($studentData['medium_of_instruction'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['result'] . '</th>
                        <td>' . htmlspecialchars($studentData['result'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['conduct'] . '</th>
                        <td>Satisfactory</td>
                    </tr>
                    <tr>
                        <th>' . $t['reason'] . '</th>
                        <td>' . htmlspecialchars($studentData['reason_for_leaving'] ?? '') . '</td>
                    </tr>
                </table>
                
                <div class="section-divider"></div>
                
                <table class="official-table">
                    <tr>
                        <th>' . $t['school_details'] . '</th>
                        <td>' . htmlspecialchars($last_school) . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['school_address'] . '</th>
                        <td>' . htmlspecialchars($studentData['school_address'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <th>' . $t['udise_no'] . '</th>
                        <td>' . htmlspecialchars($studentData['u_dise_no'] ?? '') . '</td>
                    </tr>
                </table>
                
                <div class="signature-section">
                    <div class="signature-block">
                        <div class="signature-line">' . $t['principal'] . '</div>
                    </div>
                    <div class="signature-block">
                        <div class="stamp-area">' . $t['stamp'] . '</div>
                    </div>
                </div>
                
                <div class="footer-info">
                    ' . $t['serial_no'] . ' ' . $lcNumber . ' | ' . $t['register_no'] . ' ' . htmlspecialchars($studentData['general_register_no'] ?? '') . ' | Issue Date: ' . date('d/m/Y') . '
                </div>
            </div>
        </body>
        </html>';
        
        return $html;
    }
    
    private static function dateToWords($dateStr) {
        if (empty($dateStr)) return '';
        
        $date = DateTime::createFromFormat('Y-m-d', $dateStr);
        if (!$date) {
            $date = DateTime::createFromFormat('d-m-Y', $dateStr);
        }
        if (!$date) return $dateStr;
        
        $day = $date->format('j');
        $month = $date->format('n');
        $year = $date->format('Y');
        
        $months = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        
        $days = ['', 'First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth', 'Seventh', 'Eighth', 'Ninth', 'Tenth',
                 'Eleventh', 'Twelfth', 'Thirteenth', 'Fourteenth', 'Fifteenth', 'Sixteenth', 'Seventeenth', 'Eighteenth', 'Nineteen', 'Twenty',
                 'Twenty-first', 'Twenty-second', 'Twenty-third', 'Twenty-fourth', 'Twenty-fifth', 'Twenty-sixth', 'Twenty-seventh', 'Twenty-eighth', 'Twenty-ninth', 'Thirtieth', 'Thirty-first'];
        
        $numberToWords = function($num) {
            if ($num == 0) return 'Zero';
            
            $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
                     'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen', 'Twenty'];
            $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
            
            if ($num < 21) return $ones[$num];
            if ($num < 100) return $tens[floor($num / 10)] . ($num % 10 > 0 ? '-' . $ones[$num % 10] : '');
            
            return '';
        };
        
        $dayWord = isset($days[$day]) ? $days[$day] : $numberToWords($day);
        $monthWord = $months[$month];
        $yearWord = $numberToWords($year);
        
        return "$dayWord day of $monthWord, $year";
    }
    
    public static function saveAsPDF($htmlContent, $filePath) {
        // Use our HTML to PDF converter
        require_once 'HTMLtoPDFConverter.php';
        return HTMLtoPDFConverter::convertToPDFFile($htmlContent, $filePath);
    }
    
    public static function convertHTMLtoPDF($htmlContent) {
        // Return the HTML content - in a real app, this would convert to actual PDF
        // For now, we'll improve the HTML to be more PDF-like
        return $htmlContent;
    }
}
?>