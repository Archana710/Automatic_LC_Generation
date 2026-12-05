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

// Handle language update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_language'])) {
    $new_language = $_POST['language'] ?? 'English';
    $lc_id = $_POST['lc_id'] ?? 0;
    
    try {
        // Update language
        $stmt = $pdo->prepare("UPDATE lc_records SET language = ? WHERE id = ?");
        $stmt->execute([$new_language, $lc_id]);
        
        // Regenerate the draft PDF with new language
        $stmt = $pdo->prepare("SELECT l.*, s.* FROM lc_records l 
                              JOIN students s ON l.student_id = s.id 
                              WHERE l.id = ?");
        $stmt->execute([$lc_id]);
        $lc_record = $stmt->fetch();
        
        if ($lc_record) {
            require_once '../utils/SimplePDFGenerator.php';
            $pdfContent = SimplePDFGenerator::generateLCPDF($lc_record, $lc_record['lc_number'], $new_language);
            $draft_pdf_path = "drafts/" . $lc_record['lc_number'] . "_draft.html";
            SimplePDFGenerator::saveAsPDF($pdfContent, '../' . $draft_pdf_path);
            
            // Update draft path
            $stmt = $pdo->prepare("UPDATE lc_records SET draft_pdf_path = ? WHERE id = ?");
            $stmt->execute([$draft_pdf_path, $lc_id]);
            
            $success = "Language updated successfully and draft PDF regenerated.";
            
            // Refresh the record
            $stmt = $pdo->prepare("SELECT l.*, s.*, 
                                  (SELECT GROUP_CONCAT(CONCAT(status_from, ' → ', status_to, ' (', DATE_FORMAT(changed_at, '%d %b %Y %H:%i'), ')') SEPARATOR '<br>') 
                                   FROM lc_status_logs WHERE lc_record_id = l.id) as status_history
                                  FROM lc_records l 
                                  JOIN students s ON l.student_id = s.id 
                                  WHERE l.id = ?");
            $stmt->execute([$lc_id]);
            $lc_record = $stmt->fetch();
        }
    } catch (Exception $e) {
        $error = "Error updating language: " . $e->getMessage();
    }
}

// Get LC record
$lc_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT l.*, s.*, 
                      (SELECT GROUP_CONCAT(CONCAT(status_from, ' → ', status_to, ' (', DATE_FORMAT(changed_at, '%d %b %Y %H:%i'), ')') SEPARATOR '<br>') 
                       FROM lc_status_logs WHERE lc_record_id = l.id) as status_history
                      FROM lc_records l 
                      JOIN students s ON l.student_id = s.id 
                      WHERE l.id = ?");
$stmt->execute([$lc_id]);
$lc_record = $stmt->fetch();

if (!$lc_record) {
    $error = "LC record not found.";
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
                <p>Clerk Panel</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="upload_excel.php">Upload Excel</a></li>
                <li><a href="generate_lc.php">Generate LC</a></li>
                <li><a href="manage_lc.php" class="active">Manage LC</a></li>
                <li><a href="archived_lc.php">Archived LC</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <h2>View Leaving Certificate</h2>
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
                                    
                    <div class="card">
                        <div class="card-header">
                            <h4>Update Language</h4>
                        </div>
                                        
                        <?php if ($success): ?>
                            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                        <?php endif; ?>
                                        
                        <?php if ($error && isset($_POST['update_language'])): ?>
                            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                                        
                        <form method="POST">
                            <input type="hidden" name="lc_id" value="<?php echo $lc_record['id']; ?>">
                            <div class="form-row">
                                <div class="form-col">
                                    <div class="form-group">
                                        <label for="language">Select Language:</label>
                                        <select name="language" id="language" class="form-control">
                                            <option value="English" <?php echo $lc_record['language'] == 'English' ? 'selected' : ''; ?>>English</option>
                                            <option value="Hindi" <?php echo $lc_record['language'] == 'Hindi' ? 'selected' : ''; ?>>Hindi</option>
                                            <option value="Marathi" <?php echo $lc_record['language'] == 'Marathi' ? 'selected' : ''; ?>>Marathi</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" name="update_language" class="btn btn-primary">Update Language</button>
                        </form>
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
                    <a href="manage_lc.php" class="btn btn-secondary">Back to Manage LC</a>
                    <?php if ($lc_record['status'] == 'Correction Required'): ?>
                        <button class="btn btn-warning" onclick="openEditModal(<?php echo $lc_record['id']; ?>)">Edit LC</button>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Edit Leaving Certificate</h4>
                <span class="close" onclick="closeEditModal()">&times;</span>
            </div>
            <form method="POST" action="manage_lc.php">
                <div class="modal-body">
                    <input type="hidden" name="lc_id" value="<?php echo $lc_record['id']; ?>">
                    <div class="form-group">
                        <label for="remarks">Remarks:</label>
                        <textarea name="remarks" class="form-control" rows="4" placeholder="Enter revision remarks..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" name="edit_lc" class="btn btn-warning">Submit Revision</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
    <script>
        function openEditModal(lcId) {
            document.getElementById('editModal').style.display = 'flex';
        }
        
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            var modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>