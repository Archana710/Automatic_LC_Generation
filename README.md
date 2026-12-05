# Leaving Certificate Generator

A complete web application for generating and managing Leaving Certificates for educational institutions.

## Features

### User Roles
1. **Clerk / Teacher (Admin)**
   - Login & logout
   - Upload student data via Excel
   - Validate Excel data
   - Generate LC (single & bulk)
   - Edit LC for correction
   - View LC status
   - Download & print final LC
   - Access archived LCs

2. **Student**
   - Login & logout
   - View assigned draft LC
   - Approve LC OR request correction
   - View LC status
   - Download final LC (after approval)

### Key Modules
- Authentication & Session Management
- Excel Upload & Validation
- LC Generation
- Student Review & Approval
- Approval Workflow
- Correction & Re-approval Flow
- LC Status Lifecycle Management
- Multi-language Support (English, Hindi, Marathi)

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla JS)
- **Backend**: PHP (Procedural)
- **Database**: MySQL
- **File Handling**: Native PHP (Excel parsing and PDF generation)

## Installation

1. Place the project files in your web server directory (e.g., `htdocs` for XAMPP)
2. Create a MySQL database named `lc_generator`
3. Execute the SQL schema from `config/schema.sql` to create tables
4. Configure database connection in `config/database.php` if needed
5. Access the application through your web browser

## Default Users

- **Clerk/Admin**: 
  - Username: `admin`
  - Password: `password`
  
- **Student**: 
  - Username: `student1`
  - Password: `password`

## LC Status Lifecycle

1. Draft
2. Pending Student Approval
3. Correction Required
4. Revised Draft
5. Approved
6. Finalized & Archived

## Multi-language Support

The application supports generating LCs in three languages:
- English
- Hindi
- Marathi

Students can download their final LC in their preferred language.

## Security Features

- Role-based access control
- Secure login with password hashing
- Session management
- Input validation and sanitization
- Approved LCs are read-only
- Every edit & approval is logged
- Prevention of duplicate LC numbers
- Secure file upload handling

## File Structure

```
lc-generator/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── clerk/
│   ├── dashboard.php
│   ├── upload_excel.php
│   ├── generate_lc.php
│   ├── manage_lc.php
│   ├── archived_lc.php
│   ├── view_lc.php
│   ├── finalize_lc.php
├── config/
│   ├── database.php
│   └── schema.sql
├── drafts/
├── final/
├── student/
│   ├── dashboard.php
│   ├── approve_lc.php
│   ├── view_lc.php
│   └── download_lc.php
├── index.php
├── login.php
├── logout.php
└── README.md
```

## Usage

1. **Clerk Workflow**:
   - Login as admin
   - Upload student data via Excel
   - Generate LC for students
   - Manage LC status and approvals
   - Finalize approved LCs

2. **Student Workflow**:
   - Login with assigned credentials
   - Review assigned LC drafts
   - Approve or request corrections
   - Download final approved LC

## Notes

- This is a simplified version without external dependencies
- For production use, consider adding:
  - More robust Excel parsing (using PhpSpreadsheet)
  - Professional PDF generation (using TCPDF or similar)
  - Enhanced security measures
  - Better error handling
  - Input validation improvements