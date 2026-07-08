<?php
include 'config/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = hashPassword($_POST['password']);
    $confirm_password = $_POST['confirm_password'];
    $year_level = sanitize($_POST['year_level']);
    
    // Verify passwords match
    if ($_POST['password'] != $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if username exists
        $check = $conn->query("SELECT * FROM students WHERE username = '$username'");
        if ($check->num_rows > 0) {
            $error = "Username already exists!";
        } else {
            // Insert new student
            $query = "INSERT INTO students (username, email, password, year_level) 
                      VALUES ('$username', '$email', '$password', '$year_level')";
            
            if ($conn->query($query)) {
                $success = "Registration successful! <a href='login.php'>Login here</a>";
            } else {
                $error = "Registration failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Create Account</h2>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                
                <select name="year_level" required>
                    <option value="">Select Year Level</option>
                    <option value="1">First Year</option>
                    <option value="2">Second Year</option>
                    <option value="3">Third Year</option>
                    <option value="4">Fourth Year</option>
                </select>
                
                <button type="submit">Register</button>
            </form>
            
            <p style="text-align: center; margin-top: 15px;">
                Already have an account? <a href="login.php" style="color: #004aad;">Login here</a>
            </p>
        </div>
    </div>
</body>
</html>