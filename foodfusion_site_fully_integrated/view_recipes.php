<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "foodfusion");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get filter parameters
$filter = isset($_GET['category']) ? trim($_GET['category']) : '';
$difficulty_filter = isset($_GET['difficulty']) ? trim($_GET['difficulty']) : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build SQL query
$sql = "SELECT r.recipe_id, r.title, r.description, r.category, r.difficulty, r.ingredients, r.instructions, r.created_at, u.first_name, u.last_name
        FROM recipes r 
        JOIN users u ON r.user_id = u.user_id 
        WHERE 1=1";

$params = [];
$types = "";

if (!empty($filter)) {
    $sql .= " AND r.category = ?";
    $params[] = $filter;
    $types .= "s";
}

if (!empty($difficulty_filter)) {
    $sql .= " AND r.difficulty = ?";
    $params[] = $difficulty_filter;
    $types .= "s";
}

if (!empty($search)) {
    $sql .= " AND (r.title LIKE ? OR r.description LIKE ? OR r.ingredients LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "sss";
}

$sql .= " ORDER BY r.created_at DESC";

// Prepare and execute query
if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

// Get unique categories for filter dropdown
$categories_query = "SELECT DISTINCT category FROM recipes ORDER BY category";
$categories_result = $conn->query($categories_query);
$categories = [];
while ($cat = $categories_result->fetch_assoc()) {
    $categories[] = $cat['category'];
}

$total_recipes = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recipe Collection - FoodFusion</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .recipes-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .page-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #e67e22, #f39c12);
            color: white;
            border-radius: 12px;
        }
        .page-header h1 {
            margin: 0 0 10px 0;
            font-size: 2.5em;
        }
        .filters-section { 
            background: white; 
            padding: 25px; 
            margin-bottom: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        .filters-title {
            color: #e67e22;
            margin-bottom: 20px;
            font-size: 1.2em;
        }
        .filter-row { 
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px; 
            align-items: end; 
        }
        .filter-group label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: bold; 
        }
        .filter-group input, .filter-group select { 
            width: 100%; 
            padding: 10px; 
            border: 2px solid #ddd; 
            border-radius: 4px; 
            box-sizing: border-box; 
        }
        .filter-group input:focus, .filter-group select:focus {
            border-color: #e67e22;
            outline: none;
        }
        .filter-btn { 
            padding: 10px 20px; 
            background: #e67e22; 
            color: white; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            font-weight: bold;
        }
        .filter-btn:hover { background: #d35400; }
        .clear-btn { background: #95a5a6; }
        .clear-btn:hover { background: #7f8c8d; }
        .results-info {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 6px;
            text-align: center;
        }
        .recipe-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px; 
        }
        .recipe-card { 
            background: white; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            overflow: hidden;
            transition: all 0.3s;
        }
        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .recipe-header { 
            padding: 20px; 
            background: linear-gradient(135deg, #e67e22, #f39c12); 
            color: white; 
        }
        .recipe-title { 
            margin: 0 0 10px 0; 
            font-size: 1.4em; 
        }
        .recipe-meta { 
            opacity: 0.9; 
            font-size: 0.9em; 
        }
        .recipe-body { padding: 20px; }
        .recipe-description { 
            color: #555; 
            margin-bottom: 15px; 
            line-height: 1.6; 
        }
        .recipe-tags { 
            display: flex; 
            gap: 10px; 
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .tag {
            background: #f8f9fa;
            color: #495057;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            border: 1px solid #dee2e6;
        }
        .tag.difficulty-easy { background: #d4edda; color: #155724; border-color: #c3e6cb; }
        .tag.difficulty-medium { background: #fff3cd; color: #856404; border-color: #ffeaa7; }
        .tag.difficulty-hard { background: #f8d7da; color: #721c24; border-color: #f5c6cb; }
        .recipe-details {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 15px;
            margin-top: 15px;
        }
        .detail-section {
            margin-bottom: 20px;
        }
        .detail-section:last-child {
            margin-bottom: 0;
        }
        .detail-section h4 {
            margin: 0 0 10px 0;
            color: #e67e22;
            font-size: 1.1em;
        }
        .ingredients-list, .instructions-list {
            font-size: 0.9em;
            line-height: 1.5;
            white-space: pre-line;
            color: #495057;
        }
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        .no-results-icon {
            font-size: 4em;
            margin-bottom: 20px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #e67e22;
            text-decoration: none;
            padding: 10px;
        }
        .back-link:hover {
            background: #f8f9fa;
            border-radius: 4px;
        }
        @media (max-width: 768px) {
            .recipe-grid {
                grid-template-columns: 1fr;
            }
            .filter-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="recipes-container">
        <a href="index.html" class="back-link">← Back to Home</a>
        
        <div class="page-header">
            <h1>🍳 Recipe Collection</h1>
            <p>Discover amazing recipes shared by our community of passionate cooks</p>
        </div>
        
        <div class="filters-section">
            <h3 class="filters-title">🔍 Find Your Perfect Recipe</h3>
            <form method="GET">
                <div class="filter-row">
                    <div class="filter-group">
                        <label>Search Recipes</label>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name, ingredients...">
                    </div>
                    