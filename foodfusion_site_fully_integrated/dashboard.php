
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
echo "Welcome, " . htmlspecialchars($_SESSION['first_name']);
?>
<a href="logout.php">Logout</a>
