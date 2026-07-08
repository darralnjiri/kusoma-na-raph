<?php
session_start();
include '../config/connection.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Get all students
$query = "SELECT * FROM students ORDER BY created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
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
        <h2 style="color: #004aad; margin-bottom: 20px;">👥 Registered Students</h2>
        
        <?php if ($result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Year Level</th>
                    <th>Registered</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td>Year <?php echo $row['year_level']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <div class="error">No students registered yet.</div>
        <?php endif; ?>
    </section>

    <footer>
        <p>&copy; 2024 Kusoma na Raph - Online Library System. All rights reserved.</p>
    </footer>
</body>
</html>