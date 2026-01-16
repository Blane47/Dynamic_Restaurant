-- =============================================
-- Database: restaurant_db
-- Saveurs du Cameroun - Cameroonian Restaurant
-- =============================================

-- Create database
CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

-- =============================================
-- Table: users
-- Store registered customers
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- Table: meals
-- Store available meals
-- =============================================
CREATE TABLE IF NOT EXISTS meals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(50),
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- Table: orders
-- Store customer orders
-- =============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('online', 'delivery') NOT NULL,
    status ENUM('pending', 'confirmed', 'preparing', 'delivered', 'cancelled') DEFAULT 'pending',
    delivery_address TEXT,
    phone VARCHAR(20),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =============================================
-- Table: order_items
-- Store items in each order
-- =============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    meal_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (meal_id) REFERENCES meals(id) ON DELETE CASCADE
);

-- =============================================
-- Insert sample meals data
-- =============================================
INSERT INTO meals (name, description, price, image, category, is_available) VALUES

-- Traditional Dishes
('Ndole', 'Bitterleaf stew cooked with peanuts, crayfish, and your choice of beef or fish. Served with plantains or rice.', 2500.00, 'ndole.JPG', 'Traditional', TRUE),
('Eru', 'Shredded eru leaves cooked with waterleaf, palm oil, crayfish, and assorted meat. A delicacy from the South West region.', 2000.00, 'eru.JPG', 'Traditional', TRUE),
('Achu', 'Pounded cocoyam served with rich yellow soup made from palm oil, spices, and tender meat.', 1800.00, 'Achu.JPG', 'Traditional', TRUE),
('Koki', 'Steamed black-eyed pea pudding wrapped in banana leaves, seasoned with palm oil and spices.', 1500.00, 'Koki.JPG', 'Traditional', TRUE),
('Mbongo Tchobi', 'Black spice fish stew - a unique Cameroonian dish with burnt spices giving it a distinctive dark color and smoky flavor.', 3000.00, 'mbongo.jpg', 'Traditional', TRUE),
('Egusi Pudding', 'Ground melon seed pudding steamed in banana leaves, served as a side or main dish.', 1200.00, 'egusi_pudding.JPG', 'Traditional', TRUE),

-- Grilled & BBQ
('Poulet DG', 'Directeur General chicken - fried chicken pieces with ripe plantains, vegetables, and a rich tomato sauce.', 3500.00, 'poulet DG.jpg', 'Grilled', TRUE),
('Soya', 'Spiced grilled beef skewers marinated in a blend of Cameroonian spices. Perfect as appetizer or snack.', 500.00, 'soya.jpg', 'Grilled', TRUE),
('Grilled Fish', 'Whole fish grilled to perfection with herbs and spices, served with fried plantains and pepper sauce.', 3500.00, 'grilled_fish.JPG', 'Grilled', TRUE),
('BBQ Pork', 'Tender pork ribs slow-cooked and glazed with our special BBQ sauce.', 4000.00, 'BBQ Pork.jpg', 'Grilled', TRUE),
('Kati-Kati', 'Grilled chicken marinated in a spicy pepper sauce, a popular street food favorite.', 2500.00, 'kati-kati.JPG', 'Grilled', TRUE),

-- Rice & Sides
('Fried Rice', 'Cameroonian-style fried rice with vegetables, eggs, and your choice of chicken or beef.', 2000.00, 'fried_rice.JPG', 'Rice & Sides', TRUE),
('Achombo', 'Fried ripe plantains - crispy on the outside, sweet and soft inside. Perfect side dish.', 500.00, 'Achombo.JPG', 'Rice & Sides', TRUE);

-- =============================================
-- Insert sample admin user (password: admin123)
-- =============================================
INSERT INTO users (username, email, password, full_name, phone, address) VALUES
('admin', 'admin@saveursducameroun.com', '$2y$10$8K1p/a0dL1LXMw0HXfJQOOKz0TN9.1YLmzJQ5X5bIQxzF5zMxQz6O', 'Administrator', '+237 680 900 138', 'Molyko, Buea');
