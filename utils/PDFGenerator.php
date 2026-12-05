<?php
class PDFGenerator {
    public static function generateLCPDF($studentData, $lcNumber, $language = 'English') {
        // For this simplified version, we'll generate HTML content that can be converted to PDF
        // In a real application, you would use a library like TCPDF or FPDF
        
        // Language translations
        $translations = [
            'English' => [
                'title' => 'LEAVING CERTIFICATE',
                'certify' => 'This is to certify that',
                'son_daughter' => 'son/daughter of',
                'bonafide' => 'was a bonafide student of this school from',
                'studied' => 'He/She studied in class',
                'left_due' => 'and left the school due to',
                'conduct' => 'During his/her stay in the school, his/her conduct was',
                'address' => 'Address:',
                'caste' => 'Caste:',
                'date' => 'Date:',
                'principal' => 'Principal',
                'school_name' => '[School Name]',
                'lc_number' => 'LC Number:'
            ],
            'Hindi' => [
                'title' => 'प्रमाण पत्र छोड़ना',
                'certify' => 'यह प्रमाणित करने के लिए है कि',
                'son_daughter' => 'के पुत्र/पुत्री',
                'bonafide' => 'इस स्कूल के सत्यापित छात्र थे',
                'studied' => 'उन्होंने कक्षा में अध्ययन किया',
                'left_due' => 'और के कारण स्कूल छोड़ दिया',
                'conduct' => 'स्कूल में उनके रहने के दौरान, उनका व्यवहार था',
                'address' => 'पता:',
                'caste' => 'जाति:',
                'date' => 'दिनांक:',
                'principal' => 'प्रधानाचार्य',
                'school_name' => '[विद्यालय का नाम]',
                'lc_number' => 'प्रमाण पत्र संख्या:'
            ],
            'Marathi' => [
                'title' => 'शाळा सोडण्याचा दाखला',
                'certify' => 'हे प्रमाणित करण्यासाठी आहे की',
                'son_daughter' => 'चा मुलगा/मुलगी',
                'bonafide' => 'या शाळेचा खरा विद्यार्थी होता',
                'studied' => 'त्याने या वर्गात अभ्यास केला',
                'left_due' => 'आणि च्या कारणाने शाळा सोडली',
                'conduct' => 'शाळेत राहताना, त्याचे वर्तन होते',
                'address' => 'पत्ता:',
                'caste' => 'जात:',
                'date' => 'दिनांक:',
                'principal' => 'मुख्याध्यापक',
                'school_name' => '[शाळेचे नाव]',
                'lc_number' => 'सनद क्रमांक:'
            ]
        ];
        
        $t = $translations[$language] ?? $translations['English'];
        
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>' . $t['title'] . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; }
                .header { text-align: center; margin-bottom: 30px; }
                .title { font-size: 24px; font-weight: bold; text-decoration: underline; margin-bottom: 30px; }
                .content { line-height: 1.8; font-size: 16px; }
                .signature { margin-top: 50px; text-align: right; }
                .footer { margin-top: 30px; text-align: center; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="title">' . $t['title'] . '</div>
            </div>
            
            <div class="content">
                <p>' . $t['certify'] . ' <strong>' . htmlspecialchars($studentData['name']) . '</strong>, ' . $t['son_daughter'] . ' <strong>' . htmlspecialchars($studentData['father_name']) . '</strong>, ' . $t['bonafide'] . ' <strong>' . htmlspecialchars($studentData['admission_date']) . '</strong> ' . $t['studied'] . ' <strong>' . htmlspecialchars($studentData['last_class']) . '</strong> ' . $t['left_due'] . ' "<strong>' . htmlspecialchars($studentData['reason_for_leaving']) . '</strong>".</p>
                
                <p>' . $t['address'] . ' <strong>' . htmlspecialchars($studentData['address']) . '</strong></p>
                
                <p>' . $t['caste'] . ' <strong>' . htmlspecialchars($studentData['caste']) . '</strong></p>
                
                <p>' . $t['conduct'] . ' <strong>' . ($studentData['leaving_date'] ? "satisfactory" : "good") . '</strong>.</p>
            </div>
            
            <div class="signature">
                <p>' . $t['date'] . ' ' . date('d/m/Y') . '</p>
                <p>' . $t['principal'] . '<br>' . $t['school_name'] . '</p>
            </div>
            
            <div class="footer">
                <p>' . $t['lc_number'] . ' ' . htmlspecialchars($lcNumber) . '</p>
            </div>
        </body>
        </html>';
        
        return $html;
    }
    
    public static function saveAsPDF($htmlContent, $filePath) {
        // For this simplified version, we'll save the HTML content
        // In a real application, you would convert HTML to PDF using a library
        file_put_contents($filePath, $htmlContent);
        return true;
    }
}
?>