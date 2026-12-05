<?php
session_start();
include '../config/database.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$username = $_SESSION['username'];
$error = '';

// Get LC record
$lc_id = $_GET['id'] ?? 0;

// First get the student's actual ID from the students table
$stmt = $pdo->prepare("SELECT id FROM students WHERE student_id = ?");
$stmt->execute([$username]);
$student = $stmt->fetch();

if ($student) {
    $student_db_id = $student['id'];
    $stmt = $pdo->prepare("SELECT l.*, s.*, 
                          (SELECT action_time FROM approval_history WHERE lc_record_id = l.id AND action = 'Correction Requested' ORDER BY action_time DESC LIMIT 1) as correction_requested_at,
                          (SELECT remarks FROM approval_history WHERE lc_record_id = l.id AND action = 'Correction Requested' ORDER BY action_time DESC LIMIT 1) as correction_remarks
                          FROM lc_records l 
                          JOIN students s ON l.student_id = s.id 
                          WHERE l.id = ? AND l.student_id = ?");
    $stmt->execute([$lc_id, $student_db_id]);
    $lc_record = $stmt->fetch();
} else {
    $lc_record = false;
}

if (!$lc_record) {
    $error = "LC record not found or not assigned to you.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View LC - Leaving Certificate Generator</title>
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
                <h2>View Leaving Certificate</h2>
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
                <div class="card">
                    <div class="card-header">
                        <h4>LC Details</h4>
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
                    
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label>Created Date:</label>
                                <p><?php echo date('d M Y H:i', strtotime($lc_record['created_at'])); ?></p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label>Last Updated:</label>
                                <p><?php echo date('d M Y H:i', strtotime($lc_record['updated_at'])); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if ($lc_record['status'] == 'Correction Required' && $lc_record['correction_requested_at']): ?>
                <div class="card">
                    <div class="card-header">
                        <h4>Correction Request Details</h4>
                    </div>
                    
                    <div class="form-group">
                        <label>Requested At:</label>
                        <p><?php echo date('d M Y H:i', strtotime($lc_record['correction_requested_at'])); ?></p>
                    </div>
                    
                    <div class="form-group">
                        <label>Remarks:</label>
                        <p><?php echo htmlspecialchars($lc_record['correction_remarks']); ?></p>
                    </div>
                </div>
                <?php endif; ?>
                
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
                
                <div class="action-buttons">
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>