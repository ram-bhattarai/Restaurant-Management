-- Create and select the database
CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

-- Drop existing tables if re-importing (in reverse foreign-key order)
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS `tables`;

-- 1. Tables table
CREATE TABLE `tables` (
    table_id INT AUTO_INCREMENT PRIMARY KEY,
    table_number VARCHAR(20) NOT NULL UNIQUE,
    capacity INT NOT NULL,
    status ENUM('available', 'occupied') DEFAULT 'available'
);

-- 2. Items (Menu) table
CREATE TABLE items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    is_available TINYINT(1) DEFAULT 1
);

-- 3. Orders table
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10, 2) NOT NULL,
    order_status ENUM('pending', 'preparing', 'served', 'paid') DEFAULT 'pending',
    order_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (table_id) REFERENCES `tables`(table_id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES items(item_id) ON DELETE CASCADE
);

-- Sample Data
INSERT INTO `tables` (table_number, capacity, status) VALUES
('Table 1', 2, 'available'),
('Table 2', 4, 'available'),
('Table 3', 6, 'occupied');

INSERT INTO items (item_name, category, price, is_available) VALUES
('Chicken Momo', 'Appetizer', 180.00, 1),
('Veg Chowmein', 'Main Course', 150.00, 1),
('Masala Tea', 'Beverage', 50.00, 1);