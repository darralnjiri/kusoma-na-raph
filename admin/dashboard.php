<?php
session_start();
include '../config/connection.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Get statistics
$total_docs = $conn->query("SELECT COUNT(*) as count FROM documents")->fetch_assoc()['count'];
$total_feedback = $conn->query("SELECT COUNT(*) as count FROM feedback")->fetch_assoc()['count'];
$total_downloads = $conn->query("SELECT COUNT(*) as count FROM download_logs")->fetch_assoc()['count'];
$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>🔐 ADMIN DASHBOARD</h1>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="upload.php">Upload Documents</a>
                <a href="documents.php">Manage Documents</a>
                <a href="feedbacks.php">View Feedback</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <section class="documents-container">
        <h2 style="color: #004aad; margin-bottom: 30px;">Welcome, Admin!</h2>
        
        <div class="years" style="margin-bottom: 30px;">
            <div class="card">
                <h3>📄 Total Documents</h3>
                <p style="font-size: 2em; color: #004aad; font-weight: bold;"><?php echo $total_docs; ?></p>
                <a href="documents.php">Manage</a>
            </div>

            <div class="card">
                <h3>💬 Feedback Messages</h3>
                <p style="font-size: 2em; color: #004aad; font-weight: bold;"><?php echo $total_feedback; ?></p>
                <a href="feedbacks.php">View</a>
            </div>

            <div class="card">
                <h3>⬇️ Total Downloads</h3>
                <p style="font-size: 2em; color: #004aad; font-weight: bold;"><?php echo $total_downloads; ?></p>
                <a href="documents.php">Details</a>
            </div>

            <div class="card">
                <h3>👥 Registered Students</h3>
                <p style="font-size: 2em; color: #004aad; font-weight: bold;"><?php echo $total_students; ?></p>
                <a href="users.php">Manage</a>
            </div>
        </div>

        <div class="card">
            <h3>📤 Quick Upload</h3>
            <p>Upload new learning materials for students</p>
            <a href="upload.php">Upload Now</a>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Kusoma na Raph - Online Library System. All rights reserved.</p>
    </footer>
</body>
</html>