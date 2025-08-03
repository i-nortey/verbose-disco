<?php
$conn = new mysqli("localhost", "root", "", "foodfusion");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$filter = isset($_GET['category']) ? $_GET['category'] : '';
$sql = "SELECT r.title, r.description, r.category, r.difficulty, r.ingredients, r.instructions, u.first_name
        FROM recipes r JOIN users u ON r.user_id = u.id";

if (!empty($filter)) {
    $sql .= " WHERE r.category = '" . $conn->real_escape_string($filter) . "'";
}

$sql .= " ORDER BY r.created_at DESC";
$result = $conn->query($sql);

echo "<h1>Recipe Collection</h1>";
echo "<form method='GET'>
        <label>Filter by Category:</label>
        <input type='text' name='category' value='" . htmlspecialchars($filter) . "'>
        <button type='submit'>Filter</button>
      </form><hr>";

while ($row = $result->fetch_assoc()) {
    echo "<div><h2>" . htmlspecialchars($row['title']) . "</h2>";
    echo "<p><strong>By:</strong> " . htmlspecialchars($row['first_name']) . "</p>";
    echo "<p><strong>Description:</strong> " . nl2br(htmlspecialchars($row['description'])) . "</p>";
    echo "<p><strong>Category:</strong> " . htmlspecialchars($row['category']) . "</p>";
    echo "<p><strong>Difficulty:</strong> " . htmlspecialchars($row['difficulty']) . "</p>";
    echo "<p><strong>Ingredients:</strong><br>" . nl2br(htmlspecialchars($row['ingredients'])) . "</p>";
    echo "<p><strong>Instructions:</strong><br>" . nl2br(htmlspecialchars($row['instructions'])) . "</p></div><hr>";
}
$conn->close();
?>