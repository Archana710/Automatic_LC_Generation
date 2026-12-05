# LC Certificate PDF Generation - Installation & Setup Guide

## Overview
This system generates professional Leaving Certificates in PDF format with proper formatting, stamp positioning, and multilingual support.

## Issues Fixed

### 1. ✅ Stamp Positioning
- **Before**: Stamp was positioned using absolute positioning, appearing in the center
- **After**: Stamp is now properly positioned on the right side of the signature section using flexbox layout
- **Solution**: Implemented table-based layout for TCPDF compatibility with proper cell alignment

### 2. ✅ Layout Formatting
- **Before**: Basic layout with inconsistent spacing and alignment
- **After**: 
  - Professional certificate border (3px double border)
  - Proper spacing between sections (20-30px margins)
  - Consistent font sizes (header: 22px, content: 11-14px)
  - Aligned tables with proper padding
  - Clean typography using Times New Roman font
  - Responsive design that works on screen and print

### 3. ✅ PDF Generation
- **Before**: Certificates were saved as HTML files
- **After**: 
  - Real PDF generation using TCPDF library
  - Proper PDF headers and metadata
  - Downloadable PDF files
  - Print-ready format (A4 size)

## Installation Steps

### Step 1: Install Dependencies
```bash
cd c:\xampp\htdocs\sample
composer install
```

This will install TCPDF library required for PDF generation.

### Step 2: Verify Installation
Check if `vendor` folder exists and contains TCPDF:
```
vendor/
├── tecnickcom/
│   └── tcpdf/
│       └── tcpdf.php
```

### Step 3: Database Setup
Ensure your database is properly configured in `config/database.php`

### Step 4: Folder Permissions
Make sure the following folders are writable:
```
drafts/     (755 or 777 on Linux, Read/Write on Windows)
final/      (755 or 777 on Linux, Read/Write on Windows)
```

## File Structure Changes

### New Files Created:
1. `utils/AdvancedPDFGenerator.php` - Main PDF generation class using TCPDF
2. `clerk/download_pdf.php` - Handles PDF downloads
3. `PDF_GENERATION_GUIDE.md` - This guide

### Modified Files:
1. `utils/SimplePDFGenerator.php` - Improved HTML structure and styling
2. `clerk/generate_lc.php` - Now uses AdvancedPDFGenerator
3. `clerk/finalize_lc.php` - Now uses AdvancedPDFGenerator

## Usage

### For Clerks:

#### Generating Draft LC:
1. Login as Clerk
2. Go to "Generate LC" page
3. Select students and language
4. Click "Generate LCs"
5. System will create PDF files in `drafts/` folder

#### Finalizing LC:
1. Go to "Manage LC" page
2. Find approved LC
3. Click "Finalize"
4. System creates final PDF in `final/` folder
5. Download link will be available

### Download PDF:
Click on "Download" button next to any LC to download the PDF file.

## Technical Details

### PDF Features:
- **Page Size**: A4 (210mm x 297mm)
- **Margins**: 15mm on all sides
- **Font**: Times New Roman (official certificate font)
- **Border**: 3px double black border
- **Languages Supported**: English, Hindi, Marathi

### Certificate Layout:
```
┌─────────────────────────────────────┐
│   GOVERNMENT OF MAHARASHTRA         │
│   BOARD NAME                        │
│   LEAVING CERTIFICATE               │
├─────────────────────────────────────┤
│ Serial No | Register No | Date      │
├─────────────────────────────────────┤
│ Student Details Table               │
│ - Name                              │
│ - Parent Names                      │
│ - Nationality, Religion, Caste      │
│ - Birth Details                     │
│ - School Details                    │
├─────────────────────────────────────┤
│ Signature        Stamp Area         │
│ Principal        [OFFICIAL STAMP]   │
└─────────────────────────────────────┘
```

### Stamp Positioning:
The stamp is positioned using table cells:
- Left cell: Principal signature line
- Right cell: Stamp box (100x100px)
- Both aligned at bottom using vertical-align: bottom

## Troubleshooting

### Issue: PDF not generating
**Solution**: Check if TCPDF is installed
```bash
composer show tecnickcom/tcpdf
```

### Issue: Blank PDF
**Solution**: Check PHP error logs and ensure:
- Memory limit is at least 128M
- TCPDF fonts are accessible
- File permissions are correct

### Issue: Stamp still in wrong position
**Solution**: Clear browser cache and regenerate PDF

### Issue: Special characters not displaying
**Solution**: Ensure UTF-8 encoding is set properly in TCPDF

## Code Examples

### Generate PDF Programmatically:
```php
require_once 'utils/AdvancedPDFGenerator.php';

$studentData = [
    'name' => 'John Doe',
    'father_name' => 'Robert Doe',
    'mother_name' => 'Mary Doe',
    'dob' => '2005-05-15',
    // ... other fields
];

$pdfPath = AdvancedPDFGenerator::generateTCPDF(
    $studentData,
    'LC-2026-ABC123',
    'English',
    'final/LC-2026-ABC123_final.pdf'
);

echo "PDF generated at: " . $pdfPath;
```

### Download PDF:
```html
<a href="clerk/download_pdf.php?file=final/LC-2026-ABC123_final.pdf" 
   class="btn btn-primary">
   Download PDF
</a>
```

## Browser Compatibility

The system works with all modern browsers:
- ✅ Chrome/Edge (Recommended)
- ✅ Firefox
- ✅ Safari
- ✅ Opera

## Print Instructions

For best print results:
1. Use A4 size paper (210mm x 297mm)
2. Set printer to "Actual Size" or "100%"
3. Disable "Fit to Page" option
4. Use high-quality print setting (600 DPI or higher)

## Future Enhancements

Potential improvements:
1. Add digital signature support
2. QR code for certificate verification
3. Watermark background
4. Custom color schemes
5. Bulk PDF download
6. Email PDF directly to students

## Support

For issues or questions:
1. Check this guide first
2. Review PHP error logs
3. Verify database connection
4. Contact system administrator

---

**Last Updated**: March 2026  
**Version**: 2.0  
**Author**: LC Generator Development Team
