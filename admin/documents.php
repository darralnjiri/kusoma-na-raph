<?php
session_start();
include '../config/connection.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $doc_id = sanitize($_GET['delete']);
    
    // Get file info
    $query = "SELECT filename, year_level FROM documents WHERE id = '$doc_id'";
    $result = $conn->query($query);
    $doc = $result->fetch_assoc();
    
    // Delete file
    $file_path = "../uploads/" . $doc['year_level'] . "/" . $doc['filename'];
    if (file_exists($file_path)) {
        unlink($file_path);
    }
    
    // Delete from database
    $conn->query("DELETE FROM documents WHERE id = '$doc_id'");
    $success = "Document deleted successfully!";
}

// Get all documents
$query = "SELECT * FROM documents ORDER BY uploaded_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Documents</title>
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
        <h2 style="color: #004aad; margin-bottom: 20px;">📚 All Documents</h2>
        
        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Title</th>
                    <th>Year</th>
                    <th>Type</th>
                    <th>Downloads</th>
                    <th>Uploaded</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td>Year <?php echo $row['year_level']; ?></td>
                        <td><?php echo strtoupper($row['file_type']); ?></td>
                        <td><?php echo $row['downloads']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['uploaded_at'])); ?></td>
                        <td>
                            <a href="documents.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this document?');" style="color: red; text-decoration: none;">🗑️ Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <div class="error">No documents uploaded yet.</div>
        <?php endif; ?>
    </section>

    <footer>
        <p>&copy; 2024 Kusoma na Raph - Online Library System. All rights reserved.</p>
    </footer>
</body>
</html>