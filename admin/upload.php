<?php
session_start();
include '../config/connection.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$admin_id = $_SESSION['admin_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $year = sanitize($_POST['year']);
    
    if (isset($_FILES['document']) && $_FILES['document']['error'] == 0) {
        $filename = basename($_FILES['document']['name']);
        $file_type = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $file_size = $_FILES['document']['size'];
        
        // Allowed file types
        $allowed = ['pdf', 'docx', 'doc', 'ppt', 'pptx', 'xlsx', 'xls'];
        
        if (in_array($file_type, $allowed)) {
            $upload_dir = "../uploads/$year/";
            
            // Create directory if not exists
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $unique_filename = time() . '_' . $filename;
            $upload_path = $upload_dir . $unique_filename;
            
            if (move_uploaded_file($_FILES['document']['tmp_name'], $upload_path)) {
                $query = "INSERT INTO documents (title, filename, file_type, year_level, uploaded_by, file_size) 
                          VALUES ('$title', '$unique_filename', '$file_type', '$year', '$admin_id', '$file_size')";
                
                if ($conn->query($query)) {
                    $success = "Document uploaded successfully!";
                } else {
                    $error = "Failed to save document info!";
                }
            } else {
                $error = "Failed to upload file!";
            }
        } else {
            $error = "File type not allowed! Allowed: PDF, DOCX, PPT, XLSX";
        }
    } else {
        $error = "Please select a file!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Documents</title>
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

    <div class="documents-container">
        <form method="POST" enctype="multipart/form-data">
            <h2>📤 Upload New Document</h2>
            
            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <input type="text" name="title" placeholder="Document Title (e.g., Mathematics Notes - Chapter 1)" required>
            
            <select name="year" required>
                <option value="">Select Year Level</option>
                <option value="1">First Year</option>
                <option value="2">Second Year</option>
                <option value="3">Third Year</option>
                <option value="4">Fourth Year</option>
            </select>
            
            <input type="file" name="document" accept=".pdf,.docx,.doc,.ppt,.pptx,.xlsx,.xls" required>
            
            <button type="submit">Upload Document</button>
        </form>
    </div>

    <footer>
        <p>&copy; 2024 Kusoma na Raph - Online Library System. All rights reserved.</p>
    </footer>
</body>
</html>