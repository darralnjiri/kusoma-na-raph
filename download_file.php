<?php
session_start();
include 'config/connection.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit();
}

$student_id = $_SESSION['student_id'];
$document_id = sanitize($_GET['id']);

// Get document info
$query = "SELECT * FROM documents WHERE id = '$document_id'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $doc = $result->fetch_assoc();
    $file_path = 'uploads/' . $doc['year_level'] . '/' . $doc['filename'];
    
    // Log the download
    $log_query = "INSERT INTO download_logs (student_id, document_id) VALUES ('$student_id', '$document_id')";
    $conn->query($log_query);
    
    // Update download count
    $conn->query("UPDATE documents SET downloads = downloads + 1 WHERE id = '$document_id'");
    
    // Download the file
    if (file_exists($file_path)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $doc['filename'] . '"');
        header('Content-Length: ' . filesize($file_path));
        readfile($file_path);
        exit();
    } else {
        echo "File not found!";
    }
} else {
    echo "Document not found!";
}
?>