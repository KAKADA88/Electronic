-- ============================================
-- Electronic Online Shop - Database Schema v2
-- Modern Architecture (Node.js + React)
-- ============================================
-- Enhanced schema with payment fields and optimizations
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
    avatar VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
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
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: products
-- ============================================
DROP TABLE IF EXISTS products;
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    sku VARCHAR(50) UNIQUE,
    price DECIMAL(10, 2) NOT NULL,
    compare_price DECIMAL(10, 2),
    description TEXT,
    image VARCHAR(255),
    images JSON,
    stock INT DEFAULT 0,
    category_id INT,
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_price (price),
    INDEX idx_stock (stock),
    INDEX idx_sku (sku),
    INDEX idx_featured (is_featured)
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
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    tax DECIMAL(10, 2) DEFAULT 0,
    shipping_cost DECIMAL(10, 2) DEFAULT 0,
    status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    shipping_address TEXT,
    billing_address TEXT,
    notes TEXT,
    tracking_number VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_payment_status (payment_status),
    INDEX idx_order_number (order_number),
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
    product_name VARCHAR(200),
    product_sku VARCHAR(50),
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order (order_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: payments
-- ============================================
DROP TABLE IF EXISTS payments;
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    user_id INT NOT NULL,
    transaction_id VARCHAR(100) UNIQUE,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('cod', 'bank_transfer', 'credit_card', 'paypal') NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    payment_details JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_order (order_id),
    INDEX idx_user (user_id),
    INDEX idx_status (payment_status),
    INDEX idx_method (payment_method)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- SAMPLE DATA
-- ============================================

-- Insert Admin User (password: admin123, bcrypt hash)
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@electronicshop.com', '$2b$10$YourBcryptHashHere', 'admin');

-- Insert Customer Users (password: customer123, bcrypt hash)
INSERT INTO users (name, email, password, role) VALUES 
('John Doe', 'john@example.com', '$2b$10$YourBcryptHashHere', 'customer'),
('Jane Smith', 'jane@example.com', '$2b$10$YourBcryptHashHere', 'customer');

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
INSERT INTO products (name, sku, price, compare_price, description, image, stock, category_id, is_featured) VALUES 
-- Smartphones
('iPhone 15 Pro Max', 'APL-IP15PM-256', 1199.99, 1299.99, 'Latest Apple iPhone with A17 Pro chip, 256GB storage, titanium design', 'iphone15.jpg', 15, 1, TRUE),
('Samsung Galaxy S24 Ultra', 'SAM-GS24U-256', 1299.99, 1399.99, 'Premium Android smartphone with S Pen, 200MP camera, AI features', 'galaxy-s24.jpg', 20, 1, TRUE),
('Google Pixel 8 Pro', 'GOO-PIX8P-128', 999.99, NULL, 'Google flagship with advanced AI photography and pure Android experience', 'pixel8.jpg', 25, 1, FALSE),
('OnePlus 12', 'ONE-OP12-256', 799.99, 899.99, 'Flagship killer with Snapdragon 8 Gen 3 and fast charging', 'oneplus12.jpg', 30, 1, FALSE),

-- Laptops
('MacBook Pro 16" M3 Max', 'APL-MBP16-M3', 2499.99, NULL, 'Professional laptop with M3 Max chip, 36GB RAM, stunning display', 'macbook-pro.jpg', 10, 2, TRUE),
('Dell XPS 15', 'DEL-XPS15-I9', 1799.99, 1899.99, 'Premium Windows laptop with InfinityEdge display and Intel Core i9', 'dell-xps15.jpg', 12, 2, FALSE),
('Lenovo ThinkPad X1 Carbon', 'LEN-X1C-G11', 1699.99, NULL, 'Business ultrabook with exceptional keyboard and build quality', 'thinkpad-x1.jpg', 18, 2, FALSE),
('ASUS ROG Strix G16', 'ASU-ROGG16-RTX', 1999.99, 2199.99, 'Gaming laptop with RTX 4070, 165Hz display, powerful cooling', 'rog-strix.jpg', 8, 2, TRUE),

-- Tablets
('iPad Pro 12.9" M2', 'APL-IPP129-M2', 1099.99, NULL, 'Professional tablet with M2 chip, ProMotion display, Apple Pencil support', 'ipad-pro.jpg', 22, 3, FALSE),
('Samsung Galaxy Tab S9', 'SAM-TABS9-256', 849.99, 949.99, 'Premium Android tablet with S Pen and AMOLED display', 'tab-s9.jpg', 28, 3, FALSE),

-- Accessories
('AirPods Pro 2nd Gen', 'APL-APP2-USB', 249.99, NULL, 'Apple wireless earbuds with active noise cancellation', 'airpods-pro.jpg', 50, 4, TRUE),
('Anker PowerBank 20000mAh', 'ANK-PB20K-BLK', 49.99, 59.99, 'High-capacity portable charger with fast charging support', 'powerbank.jpg', 100, 4, FALSE),
('USB-C Hub 7-in-1', 'HUB-7IN1-GRY', 39.99, NULL, 'Multi-port hub with HDMI, USB 3.0, SD card reader', 'usb-hub.jpg', 75, 4, FALSE),

-- Audio
('Sony WH-1000XM5', 'SON-WH1000-BLK', 399.99, 449.99, 'Premium noise-canceling headphones with exceptional sound quality', 'sony-wh1000xm5.jpg', 35, 5, TRUE),
('JBL Charge 5', 'JBL-CHG5-BLU', 179.99, NULL, 'Portable Bluetooth speaker with powerful bass and 20hr battery', 'jbl-charge5.jpg', 45, 5, FALSE),
('Bose QuietComfort Earbuds', 'BOS-QCE-BLK', 299.99, 349.99, 'True wireless earbuds with world-class noise cancellation', 'bose-qc.jpg', 40, 5, FALSE),

-- Cameras
('Canon EOS R6 Mark II', 'CAN-R6M2-BODY', 2499.99, NULL, 'Full-frame mirrorless camera with 24.2MP sensor and 4K video', 'canon-r6.jpg', 6, 6, FALSE),
('Sony A7 IV', 'SON-A7IV-BODY', 2499.99, 2699.99, 'Versatile full-frame camera with advanced autofocus system', 'sony-a7iv.jpg', 8, 6, FALSE),

-- Gaming
('PlayStation 5 Console', 'SON-PS5-STD', 499.99, NULL, 'Next-gen gaming console with ultra-fast SSD and ray tracing', 'ps5.jpg', 5, 7, TRUE),
('Xbox Series X', 'MSF-XSX-1TB', 499.99, NULL, 'Most powerful Xbox console with 12 teraflops of processing power', 'xbox-series-x.jpg', 7, 7, FALSE),
('Nintendo Switch OLED', 'NIN-SWOLED-WHT', 349.99, NULL, 'Hybrid gaming console with vibrant 7-inch OLED screen', 'switch-oled.jpg', 15, 7, FALSE),

-- Wearables
('Apple Watch Series 9', 'APL-AWS9-45', 429.99, NULL, 'Advanced smartwatch with health monitoring and fitness tracking', 'apple-watch9.jpg', 30, 8, TRUE),
('Samsung Galaxy Watch 6', 'SAM-GW6-44', 329.99, 379.99, 'Premium smartwatch with body composition analysis', 'galaxy-watch6.jpg', 35, 8, FALSE);

-- ============================================
-- Notes
-- ============================================
-- Passwords need to be hashed with bcrypt before inserting
-- Use bcrypt.hash('admin123', 10) for admin password
-- Use bcrypt.hash('customer123', 10) for customer password
-- Image files should be uploaded to /uploads directory
