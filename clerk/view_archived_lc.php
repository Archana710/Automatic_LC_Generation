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

// Get LC record
$lc_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT l.*, s.*, 
                      (SELECT GROUP_CONCAT(CONCAT(status_from, ' → ', status_to, ' (', DATE_FORMAT(changed_at, '%d %b %Y %H:%i'), ')') SEPARATOR '<br>') 
                       FROM lc_status_logs WHERE lc_record_id = l.id) as status_history,
                      a.archived_at
                      FROM lc_records l 
                      JOIN students s ON l.student_id = s.id 
                      JOIN archived_lcs a ON l.id = a.lc_record_id
                      WHERE l.id = ?");
$stmt->execute([$lc_id]);
$lc_record = $stmt->fetch();

if (!$lc_record) {
    $error = "Archived LC record not found.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Archived LC - Leaving Certificate Generator</title>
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
                <li><a href="generate_lc.php">Generate LC</a></li>
                <li><a href="manage_lc.php">Manage LC</a></li>
                <li><a href="archived_lc.php" class="active">Archived LC</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <h2>View Archived Leaving Certificate</h2>
                <div>
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="../logout.php" class="logout-btn">Logout</a>
                </div>
            </div>

            <!-- Content -->
            <div class="content">
                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                    <a href="archived_lc.php" class="btn btn-secondary">Back to Archived LCs</a>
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
                                <label>Archived Date:</label>
                                <p><?php echo date('d M Y H:i', strtotime($lc_record['archived_at'])); ?></p>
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
                        <h4>Status History</h4>
                    </div>
                    <div>
                        <?php if ($lc_record['status_history']): ?>
                            <p><?php echo $lc_record['status_history']; ?></p>
                        <?php else: ?>
                            <p>No status history available.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <a href="archived_lc.php" class="btn btn-secondary">Back to Archived LCs</a>
                    <a href="download_lc.php?id=<?php echo $lc_record['id']; ?>" class="btn btn-primary">Download LC</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>