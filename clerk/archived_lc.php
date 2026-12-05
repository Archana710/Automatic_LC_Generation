<?php
session_start();
include '../config/database.php';

// Check if user is logged in and is a clerk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'clerk') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle search
$search_term = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';
$language_filter = $_GET['language'] ?? '';

// Build query with filters
$sql = "SELECT l.*, s.name as student_name, s.student_id as student_code, 
               a.archived_at,
               CASE 
                   WHEN l.status = 'Finalized & Archived' THEN a.archived_at
                   ELSE l.updated_at
               END as sort_date
        FROM lc_records l 
        JOIN students s ON l.student_id = s.id 
        LEFT JOIN archived_lcs a ON l.id = a.lc_record_id 
        WHERE 1=1";

$params = [];

if ($search_term) {
    $sql .= " AND (l.lc_number LIKE ? OR s.name LIKE ? OR s.student_id LIKE ?)";
    $params[] = "%$search_term%";
    $params[] = "%$search_term%";
    $params[] = "%$search_term%";
}

if ($status_filter) {
    $sql .= " AND l.status = ?";
    $params[] = $status_filter;
}

if ($language_filter) {
    $sql .= " AND l.language = ?";
    $params[] = $language_filter;
}

$sql .= " ORDER BY sort_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$all_records = $stmt->fetchAll();

// Get status options for filter
$stmt = $pdo->query("SELECT DISTINCT status FROM lc_records ORDER BY status");
$status_options = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Get language options for filter
$stmt = $pdo->query("SELECT DISTINCT language FROM lc_records ORDER BY language");
$language_options = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archived LC - Leaving Certificate Generator</title>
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
                <h2>Archived Leaving Certificates</h2>
                <div>
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="../logout.php" class="logout-btn">Logout</a>
                </div>
            </div>

            <!-- Content -->
            <div class="content">
                <div class="card">
                    <div class="card-header">
                        <h4>All Leaving Certificates</h4>
                    </div>
                    
                    <!-- Search and Filter Form -->
                    <form method="GET" class="filter-form">
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="search">Search:</label>
                                    <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search_term); ?>" placeholder="LC Number, Student Name, or Student ID" class="form-control">
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="status">Status:</label>
                                    <select id="status" name="status" class="form-control">
                                        <option value="">All Statuses</option>
                                        <?php foreach ($status_options as $status): ?>
                                            <option value="<?php echo htmlspecialchars($status); ?>" <?php echo $status_filter == $status ? 'selected' : ''; ?>><?php echo htmlspecialchars($status); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="language">Language:</label>
                                    <select id="language" name="language" class="form-control">
                                        <option value="">All Languages</option>
                                        <?php foreach ($language_options as $language): ?>
                                            <option value="<?php echo htmlspecialchars($language); ?>" <?php echo $language_filter == $language ? 'selected' : ''; ?>><?php echo htmlspecialchars($language); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">Search</button>
                                        <?php if ($search_term || $status_filter || $language_filter): ?>
                                            <a href="archived_lc.php" class="btn btn-secondary">Clear Filters</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    <?php if (count($all_records) == 0): ?>
                        <p>No certificates found matching your criteria.</p>
                    <?php else: ?>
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
                                <?php foreach ($all_records as $record): ?>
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
                                    <td><?php echo date('d M Y H:i', strtotime($record['sort_date'])); ?></td>
                                    <td class="action-buttons">
                                        <a href="view_archived_lc.php?id=<?php echo $record['id']; ?>" class="btn btn-secondary">View</a>
                                        <a href="download_lc.php?id=<?php echo $record['id']; ?>" class="btn btn-primary">Download</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>