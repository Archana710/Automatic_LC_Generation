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

// Get students without LC
$stmt = $pdo->prepare("SELECT s.* FROM students s 
                       LEFT JOIN lc_records l ON s.id = l.student_id 
                       WHERE l.id IS NULL");
$stmt->execute();
$students = $stmt->fetchAll();

// Handle LC generation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate'])) {
    $student_ids = $_POST['student_ids'] ?? [];
    $language = $_POST['language'] ?? 'English';
    
    if (empty($student_ids)) {
        $error = "Please select at least one student.";
    } else {
        try {
            $pdo->beginTransaction();
            
            foreach ($student_ids as $student_id) {
                // Get student details
                $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
                $stmt->execute([$student_id]);
                $student = $stmt->fetch();
                
                if ($student) {
                    // Generate unique LC number
                    $lc_number = "LC-" . date('Y') . "-" . strtoupper(substr(md5(time() . $student_id), 0, 6));
                    
                    // Insert LC record
                    $stmt = $pdo->prepare("INSERT INTO lc_records (student_id, lc_number, status, language) 
                                          VALUES (?, ?, 'Draft', ?)");
                    $stmt->execute([$student_id, $lc_number, $language]);
                    $lc_record_id = $pdo->lastInsertId();
                    
                    // Generate draft PDF
                    require_once '../utils/AdvancedPDFGenerator.php';
                    $pdfPath = AdvancedPDFGenerator::generateTCPDF($student, $lc_number, $language, '../drafts/' . $lc_number . '_draft.pdf');
                    
                    // Update LC record with draft path
                    $stmt = $pdo->prepare("UPDATE lc_records SET draft_pdf_path = ? WHERE id = ?");
                    $stmt->execute([$pdfPath, $lc_record_id]);
                    
                    // Update status to Pending Student Approval
                    $stmt = $pdo->prepare("UPDATE lc_records SET status = 'Pending Student Approval' WHERE id = ?");
                    $stmt->execute([$lc_record_id]);
                    
                    // Log status change
                    $stmt = $pdo->prepare("INSERT INTO lc_status_logs (lc_record_id, status_from, status_to, changed_by) 
                                          VALUES (?, 'Draft', 'Pending Student Approval', ?)");
                    $stmt->execute([$lc_record_id, $user_id]);
                }
            }
            
            $pdo->commit();
            $success = "LCs generated successfully for " . count($student_ids) . " students.";
            
        } catch (Exception $e) {
            $pdo->rollback();
            $error = "Error generating LCs: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate LC - Leaving Certificate Generator</title>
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
                <li><a href="upload_excel.php">Upload Excel</a></li>
                <li><a href="generate_lc.php" class="active">Generate LC</a></li>
                <li><a href="manage_lc.php">Manage LC</a></li>
                <li><a href="archived_lc.php">Archived LC</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <h2>Generate Leaving Certificates</h2>
                <div>
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="../logout.php" class="logout-btn">Logout</a>
                </div>
            </div>

            <!-- Content -->
            <div class="content">
                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h4>Select Students & Language</h4>
                    </div>
                    
                    <?php if (count($students) == 0): ?>
                        <p>No students available for LC generation. Please upload student data first.</p>
                    <?php else: ?>
                        <form method="POST">
                            <div class="form-group">
                                <label>Language:</label>
                                <select name="language" class="form-control">
                                    <option value="English">English</option>
                                    <option value="Hindi">Hindi</option>
                                    <option value="Marathi">Marathi</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Select Students:</label>
                                <div class="table-responsive">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" id="select-all"></th>
                                                <th>Student ID</th>
                                                <th>Name</th>
                                                <th>Father's Name</th>
                                                <th>DOB</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($students as $student): ?>
                                            <tr>
                                                <td><input type="checkbox" name="student_ids[]" value="<?php echo $student['id']; ?>"></td>
                                                <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                                <td><?php echo htmlspecialchars($student['name']); ?></td>
                                                <td><?php echo htmlspecialchars($student['father_name']); ?></td>
                                                <td><?php echo htmlspecialchars($student['dob']); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <button type="submit" name="generate" class="btn btn-primary">Generate LCs</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
    <script>
        document.getElementById('select-all').addEventListener('change', function() {
            var checkboxes = document.querySelectorAll('input[name="student_ids[]"]');
            for (var checkbox of checkboxes) {
                checkbox.checked = this.checked;
            }
        });
    </script>
</body>
</html>