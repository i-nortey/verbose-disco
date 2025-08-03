
<?php
session_start();
require 'db.php';

define('MAX_ATTEMPTS', 5);
define('LOCKOUT_TIME', 15 * 60);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        if ($user['login_attempts'] >= MAX_ATTEMPTS && strtotime($user['last_attempt']) + LOCKOUT_TIME > time()) {
            echo "Account locked. Try again later.";
        } else {
            if (password_verify($pass, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['first_name'] = $user['first_name'];

                $pdo->prepare("UPDATE users SET login_attempts = 0, last_attempt = NULL WHERE user_id = ?")->execute([$user['user_id']]);

                header("Location: dashboard.php");
                exit;
            } else {
                $attempts = $user['login_attempts'] + 1;
                $pdo->prepare("UPDATE users SET login_attempts = ?, last_attempt = NOW() WHERE user_id = ?")->execute([$attempts, $user['user_id']]);
                echo "Invalid credentials.";
            }
        }
    } else {
        echo "No account found.";
    }
}
?>
