<?php
session_start();
include '../config/database.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$error = '';
$success = '';

// Get LC record
$lc_id = $_GET['id'] ?? 0;

// First get the student's actual ID from the students table
$stmt = $pdo->prepare("SELECT id FROM students WHERE student_id = ?");
$stmt->execute([$username]);
$student = $stmt->fetch();

if ($student) {
    $student_db_id = $student['id'];
    $stmt = $pdo->prepare("SELECT l.*, s.* FROM lc_records l 
                           JOIN students s ON l.student_id = s.id 
                           WHERE l.id = ? AND l.student_id = ?");
    $stmt->execute([$lc_id, $student_db_id]);
    $lc_record = $stmt->fetch();
} else {
    $lc_record = false;
}

if (!$lc_record) {
    $error = "LC record not found or not assigned to you.";
} else if ($lc_record['status'] != 'Pending Student Approval' && $lc_record['status'] != 'Revised Draft') {
    $error = "This LC is not available for approval at this time.";
}

// Handle approval/rejection
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$error) {
    $action = $_POST['action'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    
    if ($action != 'approve' && $action != 'reject') {
        $error = "Invalid action.";
    } else {
        try {
            $pdo->beginTransaction();
            
            if ($action == 'approve') {
                // Update status to Approved
                $stmt = $pdo->prepare("UPDATE lc_records SET status = 'Approved' WHERE id = ?");
                $stmt->execute([$lc_id]);
                
                // Log approval
                $stmt = $pdo->prepare("INSERT INTO approval_history (lc_record_id, action, user_id, remarks) 
                                      VALUES (?, 'Approved', ?, ?)");
                $stmt->execute([$lc_id, $user_id, $remarks]);
                
                // Log status change
                $stmt = $pdo->prepare("INSERT INTO lc_status_logs (lc_record_id, status_from, status_to, changed_by) 
                                      VALUES (?, ?, 'Approved', ?)");
                $stmt->execute([$lc_id, $lc_record['status'], $user_id]);
                
                $success = "LC approved successfully.";
            } else {
                // Update status to Correction Required
                $stmt = $pdo->prepare("UPDATE lc_records SET status = 'Correction Required' WHERE id = ?");
                $stmt->execute([$lc_id]);
                
                // Log rejection
                $stmt = $pdo->prepare("INSERT INTO approval_history (lc_record_id, action, user_id, remarks) 
                                      VALUES (?, 'Correction Requested', ?, ?)");
                $stmt->execute([$lc_id, $user_id, $remarks]);
                
                // Log status change
                $stmt = $pdo->prepare("INSERT INTO lc_status_logs (lc_record_id, status_from, status_to, changed_by, remarks) 
                                      VALUES (?, ?, 'Correction Required', ?, ?)");
                $stmt->execute([$lc_id, $lc_record['status'], $user_id, $remarks]);
                
                $success = "Correction requested successfully.";
            }
            
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollback();
            $error = "Error processing request: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve LC - Leaving Certificate Generator</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>LC Generator</h3>
                <p>Student Panel</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php">My LCs</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <h2>Review Leaving Certificate</h2>
                <div>
                    <span>Welcome, <?php echo htmlspecialchars($username); ?></span>
                    <a href="../logout.php" class="logout-btn">Logout</a>
                </div>
            </div>

            <!-- Content -->
            <div class="content">
                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                <?php else: ?>
                <?php if ($success): ?>
                    <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                <?php else: ?>
                <div class="card">
                    <div class="card-header">
                        <h4>LC Details for Review</h4>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label>LC Number:</label>
                                <p><?php echo htmlspecialchars($lc_record['lc_number']); ?></p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label>Status:</label>
                                <p>
                                    <span class="status-badge status-<?php 
                                        echo strtolower(str_replace(' ', '-', str_replace('&', '', $lc_record['status']))); ?>">
                                        <?php echo htmlspecialchars($lc_record['status']); ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label>Language:</label>
                                <p><?php echo htmlspecialchars($lc_record['language']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h4>Student Information</h4>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label>Student ID:</label>
                                <p><?php echo htmlspecialchars($lc_record['student_id']); ?></p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label>Name:</label>
                                <p><?php echo htmlspecialchars($lc_record['name']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label>Father's Name:</label>
                                <p><?php echo htmlspecialchars($lc_record['father_name']); ?></p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label>Mother's Name:</label>
                                <p><?php echo htmlspecialchars($lc_record['mother_name']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label>Date of Birth:</label>
                                <p><?php echo htmlspecialchars($lc_record['dob']); ?></p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label>Admission Date:</label>
                                <p><?php echo htmlspecialchars($lc_record['admission_date']); ?></p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label>Leaving Date:</label>
                                <p><?php echo htmlspecialchars($lc_record['leaving_date']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label>Address:</label>
                                <p><?php echo htmlspecialchars($lc_record['address']); ?></p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label>Caste:</label>
                                <p><?php echo htmlspecialchars($lc_record['caste']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label>Reason for Leaving:</label>
                                <p><?php echo htmlspecialchars($lc_record['reason_for_leaving']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label>Last Class:</label>
                                <p><?php echo htmlspecialchars($lc_record['last_class']); ?></p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label>Last School:</label>
                                <p><?php echo htmlspecialchars($lc_record['last_school']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h4>Your Decision</h4>
                    </div>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label for="remarks">Remarks (Optional):</label>
                            <textarea id="remarks" name="remarks" class="form-control" rows="4" placeholder="Enter any remarks or corrections needed..."></textarea>
                        </div>
                        
                        <div class="action-buttons">
                            <button type="submit" name="action" value="reject" class="btn btn-warning" 
                                    onclick="return confirm('Are you sure you want to request corrections for this LC?')">Request Corrections</button>
                            <button type="submit" name="action" value="approve" class="btn btn-success" 
                                    onclick="return confirm('Are you sure you want to approve this LC? This action cannot be undone.')">Approve LC</button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>