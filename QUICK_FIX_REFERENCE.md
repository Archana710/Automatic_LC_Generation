# Quick Reference - LC Certificate PDF Fixes

## 🎯 What Was Fixed

### Issue 1: Stamp Position ❌ → ✅
**Before:**
```css
.stamp-area {
    position: absolute;
    bottom: 120px;
    right: 50px;  /* Often appeared in wrong place */
}
```

**After:**
```php
// Table-based layout for reliable positioning
<div style="display: table-cell; width: 50%; text-align: center;">
    <div style="width: 100px; height: 100px; border: 2px solid #000;">
        OFFICIAL STAMP
    </div>
</div>
```

### Issue 2: Layout Formatting ❌ → ✅
**Before:**
- Inconsistent spacing
- Basic borders
- Poor typography
- No professional look

**After:**
- 3px double border throughout
- Consistent margins (20-30px)
- Times New Roman font
- Professional certificate design

### Issue 3: HTML instead of PDF ❌ → ✅
**Before:**
```php
file_put_contents($path, $html); // Saved as .html
```

**After:**
```php
$pdf = new TCPDF(...);
$pdf->writeHTML($html, ...);
$pdf->Output($path, 'F'); // Saves as real .pdf
```

## 📁 Files Modified

| File | Change | Purpose |
|------|--------|---------|
| `utils/SimplePDFGenerator.php` | ✅ Improved HTML structure | Better layout for certificates |
| `utils/AdvancedPDFGenerator.php` | 🆕 Created | TCPDF-based PDF generation |
| `clerk/generate_lc.php` | ✅ Updated | Uses new PDF generator |
| `clerk/finalize_lc.php` | ✅ Updated | Generates real PDFs |
| `clerk/download_pdf.php` | 🆕 Created | Handles PDF downloads |
| `clerk/view_certificate.php` | 🆕 Created | View PDFs in browser |
| `assets/css/style.css` | ✅ Updated | Added certificate viewing styles |

## 🚀 How to Use

### For Developers

**Generate PDF:**
```php
require_once 'utils/AdvancedPDFGenerator.php';

$pdfPath = AdvancedPDFGenerator::generateTCPDF(
    $studentData,
    'LC-2026-ABC123',
    'English',
    'final/LC-2026-ABC123_final.pdf'
);
```

**Download Link:**
```html
<a href="clerk/download_pdf.php?file=final/LC-2026-ABC123_final.pdf">
    Download PDF
</a>
```

**View Certificate:**
```html
<a href="clerk/view_certificate.php?id=123">
    View Certificate
</a>
```

### For Users (Clerks/Staff)

1. **Login** to your clerk account
2. **Generate LC** as usual
3. **Click "Download"** button to get PDF
4. **Print** on A4 paper for best results

## 📊 Certificate Structure

```
┌══════════════════════════════════════┐
│   GOVT OF MAHARASHTRA                │
│   BOARD NAME                         │
│   LEAVING CERTIFICATE                │
├──────────────────────────────────────┤
│ Serial: 123 | Register: ABC | Date   │
├──────────────────────────────────────┤
│ ┌─────────────────────────────────┐  │
│ │ Student Details                 │  │
│ │ - Name                          │  │
│ │ - Parent Names                  │  │
│ │ - Birth Info                    │  │
│ │ - School Info                   │  │
│ └─────────────────────────────────┘  │
├──────────────────────────────────────┤
│                                      │
│ Signature              [STAMP]       │
│ Principal              [AREA]        │
│                                      │
└──────────────────────────────────────┘
```

## 🔧 Installation Commands

```bash
# Navigate to project
cd c:\xampp\htdocs\sample

# Install dependencies
composer install

# Verify TCPDF installation
composer show tecnickcom/tcpdf

# Test PDF generation
http://localhost/sample/test_pdf_generation_new.php
```

## ✅ Testing Checklist

- [ ] Install composer dependencies
- [ ] Run test script (`test_pdf_generation_new.php`)
- [ ] Check English PDF generation
- [ ] Check Marathi PDF generation
- [ ] Check Hindi PDF generation
- [ ] Verify stamp position (right side)
- [ ] Verify layout (borders, spacing)
- [ ] Test download functionality
- [ ] Test view certificate page
- [ ] Print test on A4 paper

## 🎨 Design Specifications

**Colors:**
- Border: #000000 (Black)
- Background: #FFFFFF (White)
- Header shading: #F5F5F5 (Light Gray)

**Fonts:**
- Primary: Times New Roman
- Sizes: 
  - Header: 22-28px
  - Subheader: 16-18px
  - Content: 11-14px
  - Footer: 10-12px

**Spacing:**
- Main border: 3px double
- Section padding: 20-30px
- Table cell padding: 8-12px
- Margins: 15mm (print), 40px (screen)

**Stamp Box:**
- Size: 100x100px
- Border: 2px solid black
- Position: Right side of signature section

## 🐛 Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| PDF not generating | Run `composer install` |
| Blank PDF | Check PHP memory limit (min 128M) |
| Stamp missing | Clear browser cache |
| Unicode characters | Ensure UTF-8 encoding |
| Download fails | Check file permissions |

## 📞 Support Resources

- Full Guide: `PDF_GENERATION_GUIDE.md`
- Test Script: `test_pdf_generation_new.php`
- TCPDF Docs: https://tcpdf.org/docs/
- Composer: https://getcomposer.org/doc/

---

**Quick Start:** Just run `composer install` and test! 🚀
