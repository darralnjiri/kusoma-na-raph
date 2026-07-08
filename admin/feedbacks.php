<?php
session_start();
include '../config/connection.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Mark as read
if (isset($_GET['mark_read'])) {
    $feedback_id = sanitize($_GET['mark_read']);
    $conn->query("UPDATE feedback SET is_read = 1 WHERE id = '$feedback_id'");
}

// Delete feedback
if (isset($_GET['delete'])) {
    $feedback_id = sanitize($_GET['delete']);
    $conn->query("DELETE FROM feedback WHERE id = '$feedback_id'");
}

// Get all feedback
$query = "SELECT * FROM feedback ORDER BY created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Feedback</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>🔐 ADMIN PANEL</h1>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="upload.php">Upload</a>
                <a href="documents.php">Documents</a>
                <a href="feedbacks.php">Feedback</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <section class="documents-container">
        <h2 style="color: #004aad; margin-bottom: 20px;">💬 Student Feedback</h2>
        
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="document-item" style="flex-direction: column; align-items: flex-start;">
                    <h4>👤 <?php echo htmlspecialchars($row['student_name']); ?> 
                        <span style="font-size: 0.8em; color: #888;">
                            <?php for ($i = 0; $i < $row['rating']; $i++) echo '⭐'; ?>
                        </span>
                    </h4>
                    <p style="margin: 10px 0;"><?php echo htmlspecialchars($row['message']); ?></p>
                    <p style="font-size: 0.8em; color: #999;">
                        <?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?>
                    </p>
                    <div>
                        <?php if (!$row['is_read']): ?>
                            <a href="feedbacks.php?mark_read=<?php echo $row['id']; ?>" style="color: #004aad; margin-right: 15px;">Mark as Read</a>
                        <?php endif; ?>
                        <a href="feedbacks.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this feedback?');" style="color: red;">Delete</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="error">No feedback received yet.</div>
        <?php endif; ?>
    </section>

    <footer>
        <p>&copy; 2024 Kusoma na Raph - Online Library System. All rights reserved.</p>
    </footer>
</body>
</html>