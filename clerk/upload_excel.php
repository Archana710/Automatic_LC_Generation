<?php
session_start();
include '../config/database.php';

// Check if user is logged in and is a clerk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'clerk') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['excel_file'])) {
    $file = $_FILES['excel_file'];
    
    // Validate file
    $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($fileType != 'xlsx' && $fileType != 'xls' && $fileType != 'csv') {
        $error = "Only Excel files (.xlsx, .xls) or CSV files (.csv) are allowed.";
    } else if ($file['size'] > 5000000) { // 5MB limit
        $error = "File size exceeds 5MB limit.";
    } else {
        // Process Excel file (CSV format for simplicity)
        require_once '../utils/ExcelReader.php';
                    
        try {
            // Move uploaded file to a temporary location
            $tempFilePath = '../uploads/' . uniqid() . '.csv';
            move_uploaded_file($file['tmp_name'], $tempFilePath);
                        
            // Read and validate data
            $data = ExcelReader::read($tempFilePath);
            $validationResult = ExcelReader::validateData($data);
            $validRows = $validationResult['valid'];
            $errors = $validationResult['errors'];
            
            $valid_records = 0;
            $invalid_records = count($errors);
            $duplicate_ids = [];
            
            // Begin transaction
            $pdo->beginTransaction();
            
            foreach ($validRows as $row) {
                // Extract data
                $student_id = trim($row['student_id'] ?? '');
                $name = trim($row['name'] ?? '');
                $name_mr = trim($row['name_mr'] ?? '');
                $name_hi = trim($row['name_hi'] ?? '');
                $father_name = trim($row['father_name'] ?? '');
                $father_name_mr = trim($row['father_name_mr'] ?? '');
                $father_name_hi = trim($row['father_name_hi'] ?? '');
                $mother_name = trim($row['mother_name'] ?? '');
                $mother_name_mr = trim($row['mother_name_mr'] ?? '');
                $mother_name_hi = trim($row['mother_name_hi'] ?? '');
                $mother_tongue = trim($row['mother_tongue'] ?? '');
                $nationality = trim($row['nationality'] ?? '');
                $religion = trim($row['religion'] ?? '');
                $sub_caste = trim($row['sub_caste'] ?? '');
                $place_of_birth = trim($row['place_of_birth'] ?? '');
                $place_of_birth_mr = trim($row['place_of_birth_mr'] ?? '');
                $place_of_birth_hi = trim($row['place_of_birth_hi'] ?? '');
                $address = trim($row['address'] ?? '');
                $address_mr = trim($row['address_mr'] ?? '');
                $address_hi = trim($row['address_hi'] ?? '');
                $caste = trim($row['caste'] ?? '');
                $dob = trim($row['dob'] ?? '');
                $admission_date = trim($row['admission_date'] ?? '');
                $leaving_date = trim($row['leaving_date'] ?? '');
                $reason_for_leaving = trim($row['reason_for_leaving'] ?? '');
                $last_class = trim($row['last_class'] ?? '');
                $result = trim($row['result'] ?? '');
                $last_school = trim($row['last_school'] ?? '');
                $last_school_mr = trim($row['last_school_mr'] ?? '');
                $last_school_hi = trim($row['last_school_hi'] ?? '');
                $medium_of_instruction = trim($row['medium_of_instruction'] ?? '');
                $general_register_no = trim($row['general_register_no'] ?? '');
                $u_dise_no = trim($row['u_dise_no'] ?? '');
                $school_address = trim($row['school_address'] ?? '');
                
                // Check for duplicate student ID
                $stmt = $pdo->prepare("SELECT id FROM students WHERE student_id = ?");
                $stmt->execute([$student_id]);
                if ($stmt->fetch()) {
                    $duplicate_ids[] = $student_id;
                    continue;
                }
                
                // Insert student record
                $stmt = $pdo->prepare("INSERT INTO students (student_id, name, name_mr, name_hi, father_name, father_name_mr, father_name_hi, mother_name, mother_name_mr, mother_name_hi, mother_tongue, nationality, religion, sub_caste, place_of_birth, place_of_birth_mr, place_of_birth_hi, address, address_mr, address_hi, caste, dob, admission_date, leaving_date, reason_for_leaving, last_class, result, last_school, last_school_mr, last_school_hi, medium_of_instruction, general_register_no, u_dise_no, school_address) 
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $student_id, $name, $name_mr, $name_hi, $father_name, $father_name_mr, $father_name_hi, $mother_name, $mother_name_mr, $mother_name_hi, $mother_tongue, $nationality, $religion, $sub_caste, $place_of_birth, $place_of_birth_mr, $place_of_birth_hi, $address, $address_mr, $address_hi, $caste,
                    $dob ? date('Y-m-d', strtotime($dob)) : null,
                    $admission_date ? date('Y-m-d', strtotime($admission_date)) : null,
                    $leaving_date ? date('Y-m-d', strtotime($leaving_date)) : null,
                    $reason_for_leaving, $last_class, $result, $last_school, $last_school_mr, $last_school_hi, $medium_of_instruction, $general_register_no, $u_dise_no, $school_address
                ]);
                
                // Create student user account with default password
                $default_password = password_hash('password', PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'student')");
                $stmt->execute([$student_id, $default_password]);
                
                $valid_records++;
            }
            
            // Log upload
            $stmt = $pdo->prepare("INSERT INTO excel_upload_logs (clerk_id, filename, total_records, valid_records, invalid_records) 
                                  VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $user_id, 
                $file['name'], 
                count($data), 
                $valid_records, 
                $invalid_records
            ]);
            
            $pdo->commit();
            
            // Clean up temp file
            unlink($tempFilePath);
            
            $success = "Excel file processed successfully. Valid records: $valid_records, Invalid records: $invalid_records";
            if (!empty($duplicate_ids)) {
                $success .= ". Duplicate student IDs found: " . implode(', ', $duplicate_ids);
            }
            $success .= ". Student accounts created with default password 'password'.";
            
        } catch (Exception $e) {
            $pdo->rollback();
            $error = "Error processing Excel file: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Excel - Leaving Certificate Generator</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>LC Generator</h3>
                <p>Clerk Panel</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="upload_excel.php" class="active">Upload Excel</a></li>
                <li><a href="generate_lc.php">Generate LC</a></li>
                <li><a href="manage_lc.php">Manage LC</a></li>
                <li><a href="archived_lc.php">Archived LC</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <h2>Upload Student Data</h2>
                <div>
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="../logout.php" class="logout-btn">Logout</a>
                </div>
            </div>

            <!-- Content -->
            <div class="content">
                <div class="card">
                    <div class="card-header">
                        <h4>Upload Excel File</h4>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="excel_file">Select Excel/CSV File (.xlsx, .xls, .csv):</label>
                            <input type="file" id="excel_file" name="excel_file" accept=".xlsx,.xls,.csv" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Upload & Process</button>
                    </form>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h4>Excel Format Instructions</h4>
                    </div>
                    <p>Please ensure your Excel file follows this format:</p>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Column</th>
                                    <th>Field Name</th>
                                    <th>Required</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>A</td>
                                    <td>Student ID</td>
                                    <td>Yes</td>
                                </tr>
                                <tr>
                                    <td>B</td>
                                    <td>Name (English)</td>
                                    <td>Yes</td>
                                </tr>
                                <tr>
                                    <td>C</td>
                                    <td>Name (Marathi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>D</td>
                                    <td>Name (Hindi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>E</td>
                                    <td>Father's Name (English)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>F</td>
                                    <td>Father's Name (Marathi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>G</td>
                                    <td>Father's Name (Hindi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>H</td>
                                    <td>Mother's Name (English)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>I</td>
                                    <td>Mother's Name (Marathi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>J</td>
                                    <td>Mother's Name (Hindi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>K</td>
                                    <td>Mother Tongue</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>L</td>
                                    <td>Nationality</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>M</td>
                                    <td>Religion</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>N</td>
                                    <td>Sub-Caste</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>O</td>
                                    <td>Place of Birth (English)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>P</td>
                                    <td>Place of Birth (Marathi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>Q</td>
                                    <td>Place of Birth (Hindi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>R</td>
                                    <td>Address (English)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>S</td>
                                    <td>Address (Marathi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>T</td>
                                    <td>Address (Hindi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>U</td>
                                    <td>Caste</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>V</td>
                                    <td>Date of Birth (YYYY-MM-DD)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>W</td>
                                    <td>Admission Date (YYYY-MM-DD)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>X</td>
                                    <td>Leaving Date (YYYY-MM-DD)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>Y</td>
                                    <td>Reason for Leaving</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>Z</td>
                                    <td>Last Class</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>AA</td>
                                    <td>Result</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>AB</td>
                                    <td>Last School (English)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>AC</td>
                                    <td>Last School (Marathi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>AD</td>
                                    <td>Last School (Hindi)</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>AE</td>
                                    <td>Medium of Instruction</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>AF</td>
                                    <td>General Register No</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>AG</td>
                                    <td>U-DISE No</td>
                                    <td>No</td>
                                </tr>
                                <tr>
                                    <td>AH</td>
                                    <td>School Address</td>
                                    <td>No</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p><strong>Note:</strong> For simplicity, this application accepts CSV files. You can save your Excel file as CSV format. <a href="../sample_student_data.csv" download>Download sample CSV file</a> with all required fields for the official Maharashtra Board LC format.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>