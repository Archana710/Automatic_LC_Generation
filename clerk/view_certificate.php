<?php
session_start();
include '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get the LC record ID
$lc_id = $_GET['id'] ?? 0;

// Fetch LC record
$stmt = $pdo->prepare("SELECT l.*, s.* FROM lc_records l 
                       JOIN students s ON l.student_id = s.id 
                       WHERE l.id = ?");
$stmt->execute([$lc_id]);
$lc_record = $stmt->fetch();

if (!$lc_record) {
    die("LC record not found");
}

// Determine which PDF to show (draft or final)
$pdfPath = $lc_record['final_pdf_path'] ?? $lc_record['draft_pdf_path'] ?? '';
$pdfType = $lc_record['final_pdf_path'] ? 'Final' : 'Draft';

if (empty($pdfPath)) {
    die("PDF not generated yet");
}

$fullPdfPath = '../' . $pdfPath;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View LC - <?php echo htmlspecialchars($lc_record['lc_number']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .pdf-header {
            background: white;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .pdf-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .pdf-frame {
            width: 100%;
            height: 800px;
            border: 1px solid #ddd;
            background: #f5f5f5;
        }
        
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 10px;
        }
        
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
        }
        
        .status-draft { background: #6c757d; color: white; }
        .status-pending { background: #ffc107; color: #212529; }
        .status-approved { background: #28a745; color: white; }
        .status-finalized { background: #007bff; color: white; }
    </style>
</head>
<body>
    <div class="pdf-header no-print">
        <div class="pdf-info">
            <div>
                <a href="manage_lc.php" class="back-btn">← Back to List</a>
                <strong>LC Number:</strong> <?php echo htmlspecialchars($lc_record['lc_number']); ?>
                <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $lc_record['status'])); ?>">
                    <?php echo htmlspecialchars($lc_record['status']); ?>
                </span>
            </div>
            <div>
                <a href="download_pdf.php?file=<?php echo urlencode($pdfPath); ?>" class="pdf-download-btn">
                    ⬇️ Download PDF
                </a>
            </div>
        </div>
        <div style="margin-top: 15px;">
            <strong>Student:</strong> <?php echo htmlspecialchars($lc_record['name']); ?> |
            <strong>Type:</strong> <?php echo $pdfType; ?> Certificate |
            <strong>Language:</strong> <?php echo htmlspecialchars($lc_record['language']); ?>
        </div>
    </div>

    <div class="certificate-viewer">
        <div class="certificate-container">
            <?php if (file_exists($fullPdfPath)): ?>
                <embed src="<?php echo htmlspecialchars($fullPdfPath); ?>" 
                       type="application/pdf" 
                       class="pdf-frame"
                       width="100%" 
                       height="100%">
                <p style="text-align: center; padding: 40px;">
                    Your browser doesn't support embedded PDFs.<br>
                    <a href="download_pdf.php?file=<?php echo urlencode($pdfPath); ?>" class="pdf-download-btn">
                        Download PDF Instead
                    </a>
                </p>
            <?php else: ?>
                <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 8px;">
                    <h3 style="color: #dc3545;">⚠️ PDF File Not Found</h3>
                    <p>The PDF file could not be found at: <?php echo htmlspecialchars($pdfPath); ?></p>
                    <a href="manage_lc.php" class="back-btn">Back to Manage LC</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Print shortcut
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>
