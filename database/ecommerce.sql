-- ============================================
-- Electronic Online Shop - Database Schema
-- ============================================
-- Production-ready e-commerce database
-- Import this file into phpMyAdmin or MySQL
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS `ecommerce_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ecommerce_db`;

-- ============================================
-- Table: users
-- ============================================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: categories
-- ============================================
DROP TABLE IF EXISTS categories;
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: products
-- ============================================
DROP TABLE IF EXISTS products;
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_price (price),
    INDEX idx_stock (stock),
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: cart
-- ============================================
DROP TABLE IF EXISTS cart;
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1 CHECK (quantity > 0),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id),
    INDEX idx_user (user_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: orders
-- ============================================
DROP TABLE IF EXISTS orders;
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: order_items
-- ============================================
DROP TABLE IF EXISTS order_items;
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order (order_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- SAMPLE DATA
-- ============================================

-- Insert Admin User (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@electronicshop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert Customer Users (password: customer123)
INSERT INTO users (name, email, password, role) VALUES 
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');

-- Insert Categories
INSERT INTO categories (name, description) VALUES 
('Smartphones', 'Latest smartphones and mobile devices'),
('Laptops', 'High-performance laptops and notebooks'),
('Tablets', 'Tablets and e-readers'),
('Accessories', 'Phone and computer accessories'),
('Audio', 'Headphones, speakers, and audio equipment'),
('Cameras', 'Digital cameras and photography equipment'),
('Gaming', 'Gaming consoles and accessories'),
('Wearables', 'Smartwatches and fitness trackers');

-- Insert Sample Products (Electronics)
INSERT INTO products (name, price, description, image, stock, category_id) VALUES 
-- Smartphones
('iPhone 15 Pro Max', 1199.99, 'Latest Apple iPhone with A17 Pro chip, 256GB storage, titanium design', 'iphone15.jpg', 15, 1),
('Samsung Galaxy S24 Ultra', 1299.99, 'Premium Android smartphone with S Pen, 200MP camera, AI features', 'galaxy-s24.jpg', 20, 1),
('Google Pixel 8 Pro', 999.99, 'Google flagship with advanced AI photography and pure Android experience', 'pixel8.jpg', 25, 1),
('OnePlus 12', 799.99, 'Flagship killer with Snapdragon 8 Gen 3 and fast charging', 'oneplus12.jpg', 30, 1),

-- Laptops
('MacBook Pro 16" M3 Max', 2499.99, 'Professional laptop with M3 Max chip, 36GB RAM, stunning display', 'macbook-pro.jpg', 10, 2),
('Dell XPS 15', 1799.99, 'Premium Windows laptop with InfinityEdge display and Intel Core i9', 'dell-xps15.jpg', 12, 2),
('Lenovo ThinkPad X1 Carbon', 1699.99, 'Business ultrabook with exceptional keyboard and build quality', 'thinkpad-x1.jpg', 18, 2),
('ASUS ROG Strix G16', 1999.99, 'Gaming laptop with RTX 4070, 165Hz display, powerful cooling', 'rog-strix.jpg', 8, 2),

-- Tablets
('iPad Pro 12.9" M2', 1099.99, 'Professional tablet with M2 chip, ProMotion display, Apple Pencil support', 'ipad-pro.jpg', 22, 3),
('Samsung Galaxy Tab S9', 849.99, 'Premium Android tablet with S Pen and AMOLED display', 'tab-s9.jpg', 28, 3),

-- Accessories
('AirPods Pro 2nd Gen', 249.99, 'Apple wireless earbuds with active noise cancellation', 'airpods-pro.jpg', 50, 4),
('Anker PowerBank 20000mAh', 49.99, 'High-capacity portable charger with fast charging support', 'powerbank.jpg', 100, 4),
('USB-C Hub 7-in-1', 39.99, 'Multi-port hub with HDMI, USB 3.0, SD card reader', 'usb-hub.jpg', 75, 4),

-- Audio
('Sony WH-1000XM5', 399.99, 'Premium noise-canceling headphones with exceptional sound quality', 'sony-wh1000xm5.jpg', 35, 5),
('JBL Charge 5', 179.99, 'Portable Bluetooth speaker with powerful bass and 20hr battery', 'jbl-charge5.jpg', 45, 5),
('Bose QuietComfort Earbuds', 299.99, 'True wireless earbuds with world-class noise cancellation', 'bose-qc.jpg', 40, 5),

-- Cameras
('Canon EOS R6 Mark II', 2499.99, 'Full-frame mirrorless camera with 24.2MP sensor and 4K video', 'canon-r6.jpg', 6, 6),
('Sony A7 IV', 2499.99, 'Versatile full-frame camera with advanced autofocus system', 'sony-a7iv.jpg', 8, 6),

-- Gaming
('PlayStation 5 Console', 499.99, 'Next-gen gaming console with ultra-fast SSD and ray tracing', 'ps5.jpg', 5, 7),
('Xbox Series X', 499.99, 'Most powerful Xbox console with 12 teraflops of processing power', 'xbox-series-x.jpg', 7, 7),
('Nintendo Switch OLED', 349.99, 'Hybrid gaming console with vibrant 7-inch OLED screen', 'switch-oled.jpg', 15, 7),

-- Wearables
('Apple Watch Series 9', 429.99, 'Advanced smartwatch with health monitoring and fitness tracking', 'apple-watch9.jpg', 30, 8),
('Samsung Galaxy Watch 6', 329.99, 'Premium smartwatch with body composition analysis', 'galaxy-watch6.jpg', 35, 8);