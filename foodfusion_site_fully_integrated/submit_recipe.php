<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

$conn = new mysqli("localhost", "root", "", "foodfusion");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$title = $_POST['title'];
$description = $_POST['description'];
$category = $_POST['category'];
$difficulty = $_POST['difficulty'];
$ingredients = $_POST['ingredients'];
$instructions = $_POST['instructions'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("INSERT INTO recipes (user_id, title, description, category, difficulty, ingredients, instructions) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssss", $user_id, $title, $description, $category, $difficulty, $ingredients, $instructions);

if ($stmt->execute()) {
    echo "Recipe submitted successfully! <a href='dashboard.html'>Return to Dashboard</a>";
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>