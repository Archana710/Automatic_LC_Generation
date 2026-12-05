-- Database: lc_generator

CREATE DATABASE IF NOT EXISTS lc_generator;
USE lc_generator;

-- Table: users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('clerk', 'student') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: students
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    father_name VARCHAR(100),
    mother_name VARCHAR(100),
    address TEXT,
    caste VARCHAR(50),
    dob DATE,
    admission_date DATE,
    leaving_date DATE,
    reason_for_leaving TEXT,
    last_class VARCHAR(50),
    last_school VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: excel_upload_logs
CREATE TABLE excel_upload_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clerk_id INT,
    filename VARCHAR(255),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_records INT,
    valid_records INT,
    invalid_records INT,
    FOREIGN KEY (clerk_id) REFERENCES users(id)
);

-- Table: lc_records
CREATE TABLE lc_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    lc_number VARCHAR(50) UNIQUE,
    draft_pdf_path VARCHAR(255),
    final_pdf_path VARCHAR(255),
    status ENUM('Draft', 'Pending Student Approval', 'Correction Required', 'Revised Draft', 'Approved', 'Finalized & Archived') DEFAULT 'Draft',
    language ENUM('English', 'Hindi', 'Marathi') DEFAULT 'English',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id)
);

-- Table: lc_status_logs
CREATE TABLE lc_status_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lc_record_id INT,
    status_from VARCHAR(50),
    status_to VARCHAR(50),
    changed_by INT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    remarks TEXT,
    FOREIGN KEY (lc_record_id) REFERENCES lc_records(id),
    FOREIGN KEY (changed_by) REFERENCES users(id)
);

-- Table: approval_history
CREATE TABLE approval_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lc_record_id INT,
    action ENUM('Approved', 'Correction Requested'),
    user_id INT,
    action_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    remarks TEXT,
    FOREIGN KEY (lc_record_id) REFERENCES lc_records(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Table: archived_lcs
CREATE TABLE archived_lcs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lc_record_id INT,
    archived_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    archived_by INT,
    FOREIGN KEY (lc_record_id) REFERENCES lc_records(id),
    FOREIGN KEY (archived_by) REFERENCES users(id)
);

-- Insert sample users
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'clerk'), -- password: password
('student1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'); -- password: password