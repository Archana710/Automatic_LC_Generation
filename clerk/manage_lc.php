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

// Get all LC records
$stmt = $pdo->prepare("SELECT l.*, s.name as student_name, s.student_id as student_code FROM lc_records l 
                       JOIN students s ON l.student_id = s.id 
                       ORDER BY l.updated_at DESC");
$stmt->execute();
$lc_records = $stmt->fetchAll();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['edit_lc'])) {
        $lc_id = $_POST['lc_id'];
        $remarks = $_POST['remarks'];
        
        try {
            $pdo->beginTransaction();
            
            // Update LC details
            // In a real application, you would update specific fields here
            
            // Update status to Revised Draft if it was Correction Required
            $stmt = $pdo->prepare("SELECT status FROM lc_records WHERE id = ?");
            $stmt->execute([$lc_id]);
            $current_status = $stmt->fetch()['status'];
            
            if ($current_status == 'Correction Required') {
                $stmt = $pdo->prepare("UPDATE lc_records SET status = 'Revised Draft' WHERE id = ?");
                $stmt->execute([$lc_id]);
                
                // Log status change
                $stmt = $pdo->prepare("INSERT INTO lc_status_logs (lc_record_id, status_from, status_to, changed_by, remarks) 
                                      VALUES (?, ?, 'Revised Draft', ?, ?)");
                $stmt->execute([$lc_id, $current_status, $user_id, $remarks]);
                
                $success = "LC has been revised and sent back to student for approval.";
            }
            
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollback();
            $error = "Error updating LC: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage LC - Leaving Certificate Generator</title>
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
                <h2>Manage Leaving Certificates</h2>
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
                        <h4>All Leaving Certificates</h4>
                    </div>
                    
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>LC Number</th>
                                    <th>Student</th>
                                    <th>Student ID</th>
                                    <th>Status</th>
                                    <th>Language</th>
                                    <th>Last Updated</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lc_records as $record): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($record['lc_number']); ?></td>
                                    <td><?php echo htmlspecialchars($record['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($record['student_code']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php 
                                            echo strtolower(str_replace(' ', '-', str_replace('&', '', $record['status']))); ?>">
                                            <?php echo htmlspecialchars($record['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($record['language']); ?></td>
                                    <td><?php echo date('d M Y H:i', strtotime($record['updated_at'])); ?></td>
                                    <td class="action-buttons">
                                        <a href="view_lc.php?id=<?php echo $record['id']; ?>" class="btn btn-secondary">View</a>
                                        
                                        <?php if ($record['status'] == 'Correction Required'): ?>
                                            <button class="btn btn-warning" onclick="openEditModal(<?php echo $record['id']; ?>)">Edit</button>
                                        <?php endif; ?>
                                        
                                        <?php if ($record['status'] == 'Approved'): ?>
                                            <a href="finalize_lc.php?id=<?php echo $record['id']; ?>" class="btn btn-success">Finalize</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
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
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" id="lc_id" name="lc_id">
                    <div class="form-group">
                        <label for="remarks">Remarks:</label>
                        <textarea id="remarks" name="remarks" class="form-control" rows="4" placeholder="Enter revision remarks..."></textarea>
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
            document.getElementById('lc_id').value = lcId;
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