-- Drop existing tables if they exist
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS recipes;
DROP TABLE IF EXISTS resources;
DROP TABLE IF EXISTS users;

-- Users Table (Fixed column names)
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    login_attempts INT DEFAULT 0,
    last_attempt DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Recipes Table (Fixed with all required columns)
CREATE TABLE recipes (
    recipe_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    difficulty ENUM('Easy','Medium','Hard') NOT NULL,
    ingredients TEXT NOT NULL,
    instructions TEXT NOT NULL,
    is_featured BOOLEAN DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Comments Table
CREATE TABLE comments (
    comment_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    recipe_id INT,
    content TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (recipe_id) REFERENCES recipes(recipe_id) ON DELETE CASCADE
);

-- Resources Table
CREATE TABLE resources (
    resource_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    category ENUM('Culinary','Educational') NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    description TEXT,
    uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Insert Sample Users (with hashed passwords)
INSERT INTO users (first_name, last_name, email, password) VALUES
('Immanuel', 'Yeboah', 'immanuel@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'), -- password: test123
('Sarah', 'Lee', 'sarah.lee@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: test456

-- Insert Sample Recipes (with all required fields)
INSERT INTO recipes (user_id, title, description, category, difficulty, ingredients, instructions, is_featured) VALUES
(1, 'Authentic Jollof Rice', 'A delicious West African rice dish made with tomatoes, peppers, and aromatic spices. Perfect for family gatherings.', 'Main Course', 'Medium', 
'- 2 cups long-grain rice
- 1 can tomato paste
- 2 large tomatoes, blended
- 1 red bell pepper
- 1 onion, chopped
- 3 cloves garlic
- 1 tsp curry powder
- 1 tsp thyme
- 2 bay leaves
- Salt and pepper to taste
- 3 cups chicken stock
- Oil for cooking', 
'1. Heat oil in a large pot over medium heat
2. Sauté onions until translucent
3. Add tomato paste and cook for 5 minutes
4. Add blended tomatoes and peppers, cook for 10 minutes
5. Add spices, stock, and rice
6. Bring to boil, then reduce heat and simmer covered for 20-25 minutes
7. Let rest for 5 minutes before serving', 
TRUE),

(2, 'California Sushi Rolls', 'Fresh and delicious sushi rolls with cucumber, avocado, and crab meat. Perfect for beginners!', 'Appetizer', 'Hard',
'- 2 cups sushi rice
- 4 sheets nori seaweed
- 1 cucumber, julienned
- 1 ripe avocado, sliced
- 8 oz imitation crab meat
- 2 tbsp rice vinegar
- 1 tbsp sugar
- 1 tsp salt
- Soy sauce for serving
- Wasabi and pickled ginger',
'1. Prepare sushi rice with vinegar, sugar, and salt
2. Place nori on bamboo mat, shiny side down
3. Spread rice evenly, leaving 1-inch border
4. Add cucumber, avocado, and crab in center
5. Roll tightly using the mat
6. Slice with wet knife into 8 pieces
7. Serve with soy sauce, wasabi, and ginger',
FALSE),

(1, 'Chocolate Chip Cookies', 'Classic homemade chocolate chip cookies that are crispy on the outside and chewy on the inside.', 'Dessert', 'Easy',
'- 2¼ cups all-purpose flour
- 1 tsp baking soda
- 1 tsp salt
- 1 cup butter, softened
- ¾ cup granulated sugar
- ¾ cup brown sugar
- 2 large eggs
- 2 tsp vanilla extract
- 2 cups chocolate chips',
'1. Preheat oven to 375°F (190°C)
2. Mix flour, baking soda, and salt in bowl
3. Cream butter and both sugars until fluffy
4. Beat in eggs and vanilla
5. Gradually blend in flour mixture
6. Stir in chocolate chips
7. Drop rounded tablespoons onto baking sheets
8. Bake 9-11 minutes until golden brown
9. Cool on baking sheet for 2 minutes, then transfer to wire rack',
TRUE);

-- Insert Sample Comments
INSERT INTO comments (user_id, recipe_id, content) VALUES
(2, 1, 'This Jollof Rice recipe is absolutely amazing! My whole family loved it. The spices were perfectly balanced.'),
(1, 2, 'Tried this sushi recipe yesterday and it came out great! Thanks for the detailed instructions.'),
(2, 3, 'Best chocolate chip cookies ever! I made them for my kids and they were gone in minutes.');

-- Insert Sample Resources
INSERT INTO resources (title, category, file_path, description) VALUES
('Knife Skills 101', 'Culinary', '/resources/knife_skills.pdf', 'Learn proper knife techniques for safe and efficient cooking.'),
('Sustainable Cooking Guide', 'Educational', '/resources/sustainable_cooking.pdf', 'Tips for eco-friendly cooking and reducing food waste.'),
('Spice Guide for Beginners', 'Culinary', '/resources/spice_guide.pdf', 'Complete guide to common spices and their uses in cooking.');