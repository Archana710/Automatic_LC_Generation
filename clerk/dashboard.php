<?php
session_start();
include '../config/database.php';

// Check if user is logged in and is a clerk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'clerk') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get statistics
$stmt = $pdo->prepare("SELECT COUNT(*) as total_students FROM students");
$stmt->execute();
$total_students = $stmt->fetch()['total_students'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total_lc FROM lc_records");
$stmt->execute();
$total_lc = $stmt->fetch()['total_lc'];

$stmt = $pdo->prepare("SELECT COUNT(*) as pending_approval FROM lc_records WHERE status = 'Pending Student Approval'");
$stmt->execute();
$pending_approval = $stmt->fetch()['pending_approval'];

$stmt = $pdo->prepare("SELECT COUNT(*) as approved_lc FROM lc_records WHERE status = 'Approved'");
$stmt->execute();
$approved_lc = $stmt->fetch()['approved_lc'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clerk Dashboard - Leaving Certificate Generator</title>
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
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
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
                <h2>Dashboard</h2>
                <div>
                    <span>Welcome, <?php echo htmlspecialchars($username); ?></span>
                    <a href="../logout.php" class="logout-btn">Logout</a>
                </div>
            </div>

            <!-- Content -->
            <div class="content">
                <!-- Stats Cards -->
                <div class="card">
                    <div class="card-header">
                        <h4>Statistics Overview</h4>
                    </div>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="card" style="text-align: center;">
                                <h3><?php echo $total_students; ?></h3>
                                <p>Total Students</p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="card" style="text-align: center;">
                                <h3><?php echo $total_lc; ?></h3>
                                <p>Total LC Generated</p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="card" style="text-align: center;">
                                <h3><?php echo $pending_approval; ?></h3>
                                <p>Pending Approval</p>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="card" style="text-align: center;">
                                <h3><?php echo $approved_lc; ?></h3>
                                <p>Approved LC</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="card">
                    <div class="card-header">
                        <h4>Recent Activities</h4>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>LC Number</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->prepare("SELECT l.*, s.name as student_name FROM lc_records l 
                                                       JOIN students s ON l.student_id = s.id 
                                                       ORDER BY l.updated_at DESC LIMIT 5");
                                $stmt->execute();
                                $recent_activities = $stmt->fetchAll();
                                
                                foreach ($recent_activities as $activity): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($activity['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($activity['lc_number']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php 
                                            echo strtolower(str_replace(' ', '-', str_replace('&', '', $activity['status']))); ?>">
                                            <?php echo htmlspecialchars($activity['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($activity['updated_at'])); ?></td>
                                    <td>
                                        <a href="view_lc.php?id=<?php echo $activity['id']; ?>" class="btn btn-secondary">View</a>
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

    <script src="../assets/js/script.js"></script>
</body>
</html>