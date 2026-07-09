USE fwms;

-- ====================================
-- Table: users (Donors & NGOs)
-- ====================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('donor','ngo') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ====================================
-- Table: food_posts
-- ====================================
CREATE TABLE IF NOT EXISTS food_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    food_title VARCHAR(150) NOT NULL,
    food_description TEXT NOT NULL,
    food_image VARCHAR(255) NOT NULL,
    location VARCHAR(100) NOT NULL,
    status ENUM('available','claimed') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ====================================
-- Table: claims
-- ====================================
CREATE TABLE IF NOT EXISTS claims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_id INT NOT NULL,
    ngo_id INT NOT NULL,
    claimed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (food_id) REFERENCES food_posts(id) ON DELETE CASCADE,
    FOREIGN KEY (ngo_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ====================================
-- Dummy Data: Users
-- ====================================
INSERT INTO users (name, email, phone, password, role) VALUES
('Alice Donor', 'alice@example.com', '1234567890', '$2y$10$e0NR/zyX/2t7zTQZ9v1C5Ozg6lLqKmP5dIY1/XYzCffQ4G4XhM3cO', 'donor'),
('Bob Donor', 'bob@example.com', '0987654321', '$2y$10$e0NR/zyX/2t7zTQZ9v1C5Ozg6lLqKmP5dIY1/XYzCffQ4G4XhM3cO', 'donor'),
('Helping Hands NGO', 'helpinghands@example.com', '1112223333', '$2y$10$e0NR/zyX/2t7zTQZ9v1C5Ozg6lLqKmP5dIY1/XYzCffQ4G4XhM3cO', 'ngo'),
('Care For All NGO', 'careforall@example.com', '4445556666', '$2y$10$e0NR/zyX/2t7zTQZ9v1C5Ozg6lLqKmP5dIY1/XYzCffQ4G4XhM3cO', 'ngo');

-- Note: All passwords are hashed 'password123'

-- ====================================
-- Dummy Data: Food Posts
-- ====================================
INSERT INTO food_posts (donor_id, food_title, food_description, food_image, location, status) VALUES
(1, 'Fresh Bread', '20 loaves of freshly baked bread, available for pickup.', 'uploads/bread.jpg', 'City Center', 'available'),
(2, 'Vegetable Box', 'Assorted fresh vegetables, 10 kg total, ready to donate.', 'uploads/veggies.jpg', 'Downtown', 'available'),
(1, 'Fruit Basket', 'Assorted fruits including apples, bananas, oranges.', 'uploads/fruits.jpg', 'Uptown', 'available');

-- ====================================
-- Dummy Data: Claims (optional, initially empty)
-- ====================================
-- No claims yet; NGOs will claim food in app
