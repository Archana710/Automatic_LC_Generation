<?php
class HTMLtoPDFConverter {
    public static function convertAndDownload($htmlContent, $filename) {
        // For this implementation, we'll send the HTML with proper headers
        // In a production environment, you would use a library like TCPDF or mPDF
        
        // Set headers for HTML display
        header('Content-Type: text/html; charset=UTF-8');
        header('Content-Disposition: inline; filename="' . basename($filename, '.pdf') . '.html"');
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        
        // Add some basic styling to make it look more like a PDF
        $styledHtml = self::addPDFStyling($htmlContent);
        
        echo $styledHtml;
        exit();
    }
    
    public static function convertToPDFFile($htmlContent, $filePath) {
        // For file saving, we'll save as HTML but with PDF-like styling
        $styledHtml = self::addPDFStyling($htmlContent);
        file_put_contents($filePath, $styledHtml);
        return true;
    }
    
    private static function addPDFStyling($htmlContent) {
        // Add CSS to make HTML look more like a printable document
        $pdfStyles = "
        <style>
            @media print {
                body {
                    font-family: Arial, sans-serif;
                    font-size: 14px;
                    line-height: 1.4;
                    margin: 1cm;
                    color: #000;
                    background: #fff;
                }
                
                .header {
                    text-align: center;
                    margin-bottom: 20px;
                }
                
                .title {
                    font-size: 20px;
                    font-weight: bold;
                    text-decoration: underline;
                    margin-bottom: 20px;
                }
                
                .content {
                    line-height: 1.6;
                }
                
                .signature {
                    margin-top: 40px;
                    text-align: right;
                }
                
                .footer {
                    margin-top: 30px;
                    text-align: center;
                }
                
                .field-label {
                    font-weight: bold;
                }
                
                /* Prevent breaking inside elements */
                h1, h2, h3, h4, h5, h6, p {
                    page-break-inside: avoid;
                }
                
                /* Add page breaks before headers */
                h1, h2, h3 {
                    page-break-after: avoid;
                }
            }
            
            /* Screen display styling */
            @media screen {
                body {
                    font-family: Arial, sans-serif;
                    font-size: 14px;
                    line-height: 1.4;
                    margin: 20px auto;
                    max-width: 21cm; /* A4 width */
                    padding: 20px;
                    background: #fff;
                    box-shadow: 0 0 10px rgba(0,0,0,0.1);
                }
            }
        </style>
        ";
        
        // Insert styles into head section
        if (strpos($htmlContent, '</head>') !== false) {
            $htmlContent = str_replace('</head>', $pdfStyles . '</head>', $htmlContent);
        } else {
            $htmlContent = str_replace('<head>', '<head>' . $pdfStyles, $htmlContent);
        }
        
        return $htmlContent;
    }
}
?>