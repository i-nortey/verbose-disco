<?php
// Start output buffering to prevent header issues
ob_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "foodfusion");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_POST) {
    $firstName = trim($_POST['first_Name']);
    $lastName = trim($_POST['last_    <?php
    <?php
    // Start output buffering to prevent header issues
    ob_start();
    
    // Database connection
    $conn = new mysqli("localhost", "root", "", "foodfusion");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    if ($_POST) {
        // Use correct POST keys from your HTML form
        $firstName = trim($_POST['first_name']);
        $lastName = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        // Validate inputs
        if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
            die("All fields are required. <a href='index.html'>← Go back</a>");
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("Invalid email format. <a href='index.html'>← Go back</a>");
        }
        
        if (strlen($password) < 6) {
            die("Password must be at least 6 characters long. <a href='index.html'>← Go back</a>");
        }
        
        // Check if email already exists
        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $result = $checkEmail->get_result();
        
        if ($result->num_rows > 0) {
            die("Email already registered. <a href='login.html'>Login here</a>");
        }
        
        // Hash password and insert user (use password_hash column)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password_hash) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $firstName, $lastName, $email, $hashedPassword);
        
        if ($stmt->execute()) {
            // Registration successful, redirect to login with success message
            header("Location: login.html?success=1");
            exit();
        } else {
            echo "Registration failed. Error: " . $stmt->error . " <a href='index.html'>← Try again</a>";
        }
        
        $stmt->close();
        $checkEmail->close();
    } else {
        // If accessed directly, redirect to home
        header("Location: index.html");
        exit();
    }
    
    $conn->close();
    ob_end_flush();Name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validate inputs
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        die("All fields are required. <a href='index.html'>← Go back</a>");
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format. <a href='index.html'>← Go back</a>");
    }
    
    if (strlen($password) < 6) {
        die("Password must be at least 6 characters long. <a href='index.html'>← Go back</a>");
    }
    
    // Check if email already exists
    $checkEmail = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $result = $checkEmail->get_result();
    
    if ($result->num_rows > 0) {
        die("Email already registered. <a href='login.html'>Login here</a>");
    }
    
    // Hash password and insert user
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $firstName, $lastName, $email, $hashedPassword);
    
    if ($stmt->execute()) {
        // Registration successful, redirect to login with success message
        header("Location: login.html?success=1");
        exit();
    } else {
        echo "Registration failed. Error: " . $stmt->error . " <a href='index.html'>← Try again</a>";
    }
    
    $stmt->close();
    $checkEmail->close();
} else {
    // If accessed directly, redirect to home
    header("Location: index.html");
    exit();
}

$conn->close();
ob_end_flush();
?>