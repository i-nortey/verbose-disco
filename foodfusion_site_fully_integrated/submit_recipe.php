<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "foodfusion");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_POST) {
    // Get and validate form data
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $difficulty = trim($_POST['difficulty']);
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    $user_id = $_SESSION['user_id'];
    
    // Basic validation
    if (empty($title) || empty($description) || empty($category) || empty($difficulty) || empty($ingredients) || empty($instructions)) {
        showError("All fields are required.");
        exit();
    }
    
    // Validate difficulty level
    $validDifficulties = ['Easy', 'Medium', 'Hard'];
    if (!in_array($difficulty, $validDifficulties)) {
        showError("Invalid difficulty level.");
        exit();
    }
    
    // Insert recipe into database
    $stmt = $conn->prepare("INSERT INTO recipes (user_id, title, description, category, difficulty, ingredients, instructions) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $user_id, $title, $description, $category, $difficulty, $ingredients, $instructions);
    
    if ($stmt->execute()) {
        $recipe_id = $conn->insert_id;
        showSuccess($title);
    } else {
        showError("Database error: " . $stmt->error);
    }
    
    $stmt->close();
} else {
    header("Location: submit_recipe.html");
    exit();
}

$conn->close();

function showSuccess($title) {
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Recipe Submitted - FoodFusion</title>
        <link rel='stylesheet' href='styles.css'>
        <style>
            .success-container { 
                max-width: 600px; 
                margin: 50px auto; 
                padding: 40px; 
                background: linear-gradient(135deg, #d4edda, #c3e6cb); 
                border: 1px solid #c3e6cb; 
                border-radius: 12px; 
                text-align: center;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            }
            .success-icon {
                font-size: 4em;
                margin-bottom: 20px;
            }
            .success-title { 
                color: #155724; 
                margin-bottom: 15px;
                font-size: 1.8em;
            }
            .success-message { 
                color: #155724; 
                margin-bottom: 30px;
                font-size: 1.1em;
                line-height: 1.5;
            }
            .btn-group {
                display: flex;
                gap: 15px;
                justify-content: center;
                flex-wrap: wrap;
            }
            .btn { 
                display: inline-block; 
                padding: 12px 24px; 
                background: #e67e22; 
                color: white; 
                text-decoration: none; 
                border-radius: 6px;
                font-weight: bold;
                transition: all 0.3s;
            }
            .btn:hover { 
                background: #d35400;
                transform: translateY(-2px);
            }
            .btn-secondary {
                background: #6c757d;
            }
            .btn-secondary:hover {
                background: #545b62;
            }
        </style>
    </head>
    <body>
        <div class='success-container'>
            <div class='success-icon'>🎉</div>
            <h2 class='success-title'>Recipe Submitted Successfully!</h2>
            <p class='success-message'>
                Your recipe '<strong>$title</strong>' has been added to the FoodFusion collection.<br>
                Thank you for sharing your culinary creativity with our community!
            </p>
            <div class='btn-group'>
                <a href='view_recipes.php' class='btn'>🍳 View All Recipes</a>
                <a href='dashboard.html' class='btn btn-secondary'>📊 Dashboard</a>
                <a href='submit_recipe.html' class='btn'>➕ Submit Another</a>
            </div>
        </div>
    </body>
    </html>";
}

function showError($message) {
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Error - FoodFusion</title>
        <link rel='stylesheet' href='styles.css'>
        <style>
            .error-container { 
                max-width: 500px; 
                margin: 50px auto; 
                padding: 30px; 
                background: #f8d7da; 
                border: 1px solid #f5c6cb; 
                border-radius: 8px; 
                text-align: center; 
            }
            .error-title { color: #721c24; margin-bottom: 15px; }
            .error-message { color: #721c24; margin-bottom: 20px; }
            .btn { 
                display: inline-block; 
                padding: 10px 20px; 
                background: #e67e22; 
                color: white; 
                text-decoration: none; 
                border-radius: 4px; 
            }
        </style>
    </head>
    <body>
        <div class='error-container'>
            <h2 class='error-title'>❌ Error Submitting Recipe</h2>
            <p class='error-message'>$message</p>
            <a href='submit_recipe.html' class='btn'>← Try Again</a>
        </div>
    </body>
    </html>";
}
?>