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

// Get student's LC records
// First get the student's actual ID from the students table
$stmt = $pdo->prepare("SELECT id FROM students WHERE student_id = ?");
$stmt->execute([$username]);
$student = $stmt->fetch();

if ($student) {
    $student_db_id = $student['id'];
    $stmt = $pdo->prepare("SELECT l.*, s.name as student_name FROM lc_records l 
                           JOIN students s ON l.student_id = s.id 
                           WHERE l.student_id = ? 
                           ORDER BY l.created_at DESC");
    $stmt->execute([$student_db_id]);
    $lc_records = $stmt->fetchAll();
} else {
    $lc_records = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Leaving Certificate Generator</title>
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
                <li><a href="dashboard.php" class="active">My LCs</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <h2>My Leaving Certificates</h2>
                <div>
                    <span>Welcome, <?php echo htmlspecialchars($username); ?></span>
                    <a href="../logout.php" class="logout-btn">Logout</a>
                </div>
            </div>

            <!-- Content -->
            <div class="content">
                <?php if (count($lc_records) == 0): ?>
                <div class="card">
                    <p>You don't have any leaving certificates yet.</p>
                </div>
                <?php else: ?>
                <div class="card">
                    <div class="card-header">
                        <h4>My Leaving Certificates</h4>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>LC Number</th>
                                    <th>Status</th>
                                    <th>Language</th>
                                    <th>Created Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lc_records as $record): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($record['lc_number']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php 
                                            echo strtolower(str_replace(' ', '-', str_replace('&', '', $record['status']))); ?>">
                                            <?php echo htmlspecialchars($record['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($record['language']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($record['created_at'])); ?></td>
                                    <td class="action-buttons">
                                        <?php if ($record['status'] == 'Pending Student Approval'): ?>
                                            <a href="approve_lc.php?id=<?php echo $record['id']; ?>" class="btn btn-success">Review</a>
                                        <?php elseif ($record['status'] == 'Correction Required'): ?>
                                            <a href="view_lc.php?id=<?php echo $record['id']; ?>" class="btn btn-warning">View Feedback</a>
                                        <?php else: ?>
                                            <a href="view_lc.php?id=<?php echo $record['id']; ?>" class="btn btn-secondary">View</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>