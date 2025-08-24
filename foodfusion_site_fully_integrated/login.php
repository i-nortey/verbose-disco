<?php
// Start session and output buffering
session_start();
ob_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "foodfusion");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_POST) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        header("Location: login.html?error=1");
        exit();
    }
    
    // Get user data
    $stmt = $conn->prepare("SELECT user_id, first_name, last_name, password, login_attempts, last_attempt FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Check for too many failed attempts (basic rate limiting)
        if ($row['login_attempts'] >= 5 && $row['last_attempt'] && 
            (time() - strtotime($row['last_attempt'])) < 900) { // 15 minutes
            die("
            <!DOCTYPE html>
            <html><head><title>Account Locked</title><link rel='stylesheet' href='styles.css'></head>
            <body style='text-align: center; padding: 50px;'>
                <h2 style='color: #e74c3c;'>Account Temporarily Locked</h2>
                <p>Too many failed login attempts. Please try again in 15 minutes.</p>
                <a href='login.html' style='color: #e67e22;'>← Back to Login</a>
            </body></html>");
        }
        
        // Verify password
        if (password_verify($password, $row['password'])) {
            // Reset login attempts on successful login
            $resetAttempts = $conn->prepare("UPDATE users SET login_attempts = 0, last_attempt = NULL WHERE user_id = ?");
            $resetAttempts->bind_param("i", $row['user_id']);
            $resetAttempts->execute();
            
            // Set session variables
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['first_name'] = $row['first_name'];
            $_SESSION['last_name'] = $row['last_name'];
            $_SESSION['email'] = $email;
            
            // Redirect to dashboard
            header("Location: dashboard.html");
            exit();
        } else {
            // Increment failed attempts
            $incrementAttempts = $conn->prepare("UPDATE users SET login_attempts = login_attempts + 1, last_attempt = CURRENT_TIMESTAMP WHERE user_id = ?");
            $incrementAttempts->bind_param("i", $row['user_id']);
            $incrementAttempts->execute();
            
            header("Location: login.html?error=1");
            exit();
        }
    } else {
        // User not found
        header("Location: login.html?error=1");
        exit();
    }
    
    $stmt->close();
} else {
    // If accessed directly, redirect to login
    header("Location: login.html");
    exit();
}

$conn->close();
ob_end_flush();
?>
