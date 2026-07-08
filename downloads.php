<?php
session_start();
include 'config/connection.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit();
}

$student_id = $_SESSION['student_id'];
$year = isset($_GET['year']) ? sanitize($_GET['year']) : $_SESSION['year_level'];

// Get documents for the selected year
$query = "SELECT * FROM documents WHERE year_level = '$year' ORDER BY uploaded_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Download Materials</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>📚 KUSOMA NA RAPH</h1>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="downloads.php">Library</a>
                <a href="feedback.php">Feedback</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <section class="documents-container">
        <h2 style="color: #004aad; margin-bottom: 30px;">Year <?php echo $year; ?> Materials</h2>
        
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="document-item">
                    <div>
                        <h4>📄 <?php echo htmlspecialchars($row['title']); ?></h4>
                        <p>Type: <?php echo strtoupper($row['file_type']); ?> | 
                           Size: <?php echo round($row['file_size'] / 1024, 2); ?> KB | 
                           Downloads: <?php echo $row['downloads']; ?></p>
                        <p style="font-size: 0.8em; color: #999;">
                            Uploaded: <?php echo date('M d, Y', strtotime($row['uploaded_at'])); ?>
                        </p>
                    </div>
                    <a href="download_file.php?id=<?php echo $row['id']; ?>">⬇️ Download</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="error">No documents available for Year <?php echo $year; ?> yet.</div>
        <?php endif; ?>
    </section>

    <footer>
        <p>&copy; 2024 Kusoma na Raph - Online Library System. All rights reserved.</p>
    </footer>
</body>
</html>