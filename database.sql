-- ========================================================
-- Database Schema for Khabi Naki Food Shop Website
-- Database Name: khabi_naki_db
-- ========================================================

CREATE DATABASE IF NOT EXISTS `khabi_naki_db`;
USE `khabi_naki_db`;

-- 1. Table for Food Items
CREATE TABLE IF NOT EXISTS `food_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `category` VARCHAR(50) NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `description` TEXT,
    `image_url` VARCHAR(255) DEFAULT 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=60',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table for Customer Orders
CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `customer_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `address` TEXT NOT NULL,
    `total_amount` DECIMAL(10,2) NOT NULL,
    `payment_method` VARCHAR(50) DEFAULT 'Cash on Delivery',
    `status` VARCHAR(30) DEFAULT 'Pending',
    `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Table for Order Items (What food was in which order)
CREATE TABLE IF NOT EXISTS `order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `food_name` VARCHAR(100) NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `quantity` INT NOT NULL,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
);

-- 4. Table for Contact Messages
CREATE TABLE IF NOT EXISTS `messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `message` TEXT NOT NULL,
    `sent_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================================================
-- Insert Sample Food Items
-- ========================================================
INSERT INTO `food_items` (`name`, `category`, `price`, `description`, `image_url`) VALUES
('Classic Beef Burger', 'Fast Food', 180.00, 'Juicy grilled beef patty with fresh lettuce, melted cheese, and special house sauce.', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500&auto=format&fit=crop&q=60'),
('Crispy Fried Chicken (2 Pcs)', 'Fast Food', 150.00, 'Crispy on the outside, tender and juicy on the inside with secret spices.', 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=500&auto=format&fit=crop&q=60'),
('Chicken Dum Biryani', 'Rice Dishes', 250.00, 'Aromatic basmati rice cooked with marinated chicken, potatoes, and fragrant spices.', 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=500&auto=format&fit=crop&q=60'),
('Kacchi Biryani Special', 'Rice Dishes', 320.00, 'Traditional mutton kacchi served with tender meat, potato, and borhani.', 'https://images.unsplash.com/photo-1633945274405-b6c8069047b0?w=500&auto=format&fit=crop&q=60'),
('Chicken Cheese Pizza (8 inch)', 'Fast Food', 350.00, 'Loaded with mozzarella cheese, seasoned chicken cubes, onions, and capsicum.', 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=500&auto=format&fit=crop&q=60'),
('Spicy Chicken Chowmein', 'Snacks', 140.00, 'Stir-fried noodles with shredded chicken, fresh vegetables, and chili garlic sauce.', 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=500&auto=format&fit=crop&q=60'),
('Cold Chocolate Milkshake', 'Drinks', 110.00, 'Rich chilled milk blended with dark chocolate syrup and ice cream.', 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=500&auto=format&fit=crop&q=60'),
('Refreshing Lemon Mint Mojito', 'Drinks', 80.00, 'Crisp soda with fresh lemon juice, crushed mint leaves, and a dash of black salt.', 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=500&auto=format&fit=crop&q=60');
