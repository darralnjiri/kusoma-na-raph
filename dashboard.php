<?php
session_start();
include 'config/connection.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit();
}

$student_id = $_SESSION['student_id'];
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>📚 KUSOMA NA RAPH</h1>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="downloads.php?year=<?php echo $_SESSION['year_level']; ?>">My Library</a>
                <a href="feedback.php">Send Feedback</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
            <p>Your personalized learning hub is ready</p>
        </div>
    </section>

    <section class="documents-container">
        <h3 style="color: #004aad; margin-bottom: 20px;">Quick Access</h3>
        
        <div class="card">
            <h4>📁 Browse Documents</h4>
            <p>Download notes, assignments, and exam materials for your year level</p>
            <a href="downloads.php?year=<?php echo $_SESSION['year_level']; ?>">Go to Library</a>
        </div>

        <div class="card" style="margin-top: 15px;">
            <h4>💬 Send Feedback</h4>
            <p>Share your suggestions and feedback about the learning materials</p>
            <a href="feedback.php">Give Feedback</a>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Kusoma na Raph - Online Library System. All rights reserved.</p>
    </footer>
</body>
</html>