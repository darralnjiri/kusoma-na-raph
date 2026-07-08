<?php
session_start();
include 'config/connection.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['username'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = sanitize($_POST['message']);
    $rating = isset($_POST['rating']) ? sanitize($_POST['rating']) : 5;
    
    $query = "INSERT INTO feedback (student_id, student_name, message, rating) 
              VALUES ('$student_id', '$student_name', '$message', '$rating')";
    
    if ($conn->query($query)) {
        $success = "Thank you! Your feedback has been sent.";
    } else {
        $error = "Failed to send feedback. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send Feedback</title>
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

    <div class="documents-container">
        <form method="POST">
            <h2>📝 Send Us Your Feedback</h2>
            
            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <label for="rating">How would you rate our library?</label>
            <select name="rating" required>
                <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                <option value="4">⭐⭐⭐⭐ Good</option>
                <option value="3">⭐⭐⭐ Average</option>
                <option value="2">⭐⭐ Poor</option>
                <option value="1">⭐ Very Poor</option>
            </select>
            
            <textarea name="message" placeholder="Share your thoughts, suggestions, or issues..." required></textarea>
            
            <button type="submit">Send Feedback</button>
        </form>
    </div>

    <footer>
        <p>&copy; 2024 Kusoma na Raph - Online Library System. All rights reserved.</p>
    </footer>
</body>
</html>