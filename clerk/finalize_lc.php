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

// Get LC record
$lc_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT l.*, s.* FROM lc_records l 
                       JOIN students s ON l.student_id = s.id 
                       WHERE l.id = ? AND l.status = 'Approved'");
$stmt->execute([$lc_id]);
$lc_record = $stmt->fetch();

if (!$lc_record) {
    $error = "LC record not found or not ready for finalization.";
}

// Handle finalization
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$error) {
    try {
        $pdo->beginTransaction();
        
        // Generate final PDF
        require_once '../utils/AdvancedPDFGenerator.php';
        $final_pdf_path = AdvancedPDFGenerator::generateTCPDF($lc_record, $lc_record['lc_number'], $lc_record['language'], '../final/' . $lc_record['lc_number'] . '_final.pdf');
        
        // Update LC record
        $stmt = $pdo->prepare("UPDATE lc_records SET 
                              final_pdf_path = ?, 
                              status = 'Finalized & Archived' 
                              WHERE id = ?");
        $stmt->execute([$final_pdf_path, $lc_id]);
        
        // Log status change
        $stmt = $pdo->prepare("INSERT INTO lc_status_logs (lc_record_id, status_from, status_to, changed_by) 
                              VALUES (?, 'Approved', 'Finalized & Archived', ?)");
        $stmt->execute([$lc_id, $user_id]);
        
        // Archive the LC
        $stmt = $pdo->prepare("INSERT INTO archived_lcs (lc_record_id, archived_by) 
                              VALUES (?, ?)");
        $stmt->execute([$lc_id, $user_id]);
        
        $pdo->commit();
        $success = "LC finalized and archived successfully.";
        
    } catch (Exception $e) {
        $pdo->rollback();
        $error = "Error finalizing LC: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalize LC - Leaving Certificate Generator</title>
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
                <li><a href="archived_lc.php">Archived LC</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <h2>Finalize Leaving Certificate</h2>
                <div>
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="../logout.php" class="logout-btn">Logout</a>
                </div>
            </div>

            <!-- Content -->
            <div class="content">
                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                    <a href="manage_lc.php" class="btn btn-secondary">Back to Manage LC</a>
                <?php else: ?>
                <?php if ($success): ?>
                    <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                    <a href="archived_lc.php" class="btn btn-primary">View Archived LCs</a>
                <?php else: ?>
                <div class="card">
                    <div class="card-header">
                        <h4>Confirm Finalization</h4>
                    </div>
                    
                    <p>You are about to finalize and archive the following Leaving Certificate. This action will:</p>
                    <ul>
                        <li>Generate the final PDF document</li>
                        <li>Lock the certificate from further editing</li>
                        <li>Move it to the archived section</li>
                    </ul>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label>LC Number:</label>
                                <p><?php echo htmlspecialchars($lc_record['lc_number']); ?></p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label>Student Name:</label>
                                <p><?php echo htmlspecialchars($lc_record['name']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <form method="POST">
                        <div class="action-buttons">
                            <a href="manage_lc.php" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success" 
                                    onclick="return confirm('Are you sure you want to finalize this LC? This action cannot be undone.')">
                                Confirm Finalization
                            </button>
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