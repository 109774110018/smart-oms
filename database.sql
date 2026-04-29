-- Smart Order Management System Database
-- ITEL 203 - Web Systems and Technologies

CREATE DATABASE IF NOT EXISTS db_smart_oms;
USE db_smart_oms;

-- ============================================
-- TABLE 1: users (Authentication)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE 2: customers (Main Entity)
-- ============================================
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    address TEXT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- TABLE 3: orders (Transaction Table)
-- ============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10, 2) NOT NULL,
    total_amount DECIMAL(10, 2) GENERATED ALWAYS AS (quantity * unit_price) STORED,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- SEED DATA: Users (plain text passwords)
-- ============================================
INSERT INTO users (username, password, full_name, role) VALUES
('admin', 'password', 'System Administrator', 'admin'),
('Leslie', 'password', 'Lebrone James', 'staff'),
('Marcel', 'password', 'David SK', 'staff'),
('Carl', 'password', 'Julian Malolos', 'admin');

-- ============================================
-- SEED DATA: Customers
-- ============================================
INSERT INTO customers (first_name, last_name, email, phone, address, created_by) VALUES
('Aaron', 'Mercado', 'santefehood@gmail.com', '1213243', '', 4),
('Clyde', 'Del Valle', 'titoronnell@gmail.com', '939727', '', 4),
('Sam', 'Ceremonia', 'dondonOfficial@gmail.com', '089378', '', 4),
('Ivan', 'Macalalad', 'jp@gmail.com', '08937892', '', 4),
('Kenjie', 'Corcega', 'angel''s@gmail.com', '3315621', '', 4);

-- ============================================
-- SEED DATA: Orders
-- ============================================
INSERT INTO orders (customer_id, product_name, quantity, unit_price, status, notes, created_by) VALUES
(2, 'Bumper', 1, 15000.00, 'pending', NULL, 4),
(3, 'Weights', 1, 5000.00, 'processing', NULL, 4),
(1, 'Camel', 5, 50.00, 'completed', NULL, 4);
