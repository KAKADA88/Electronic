-- ============================================
-- Migration: Update to v2 Schema
-- Run this in phpMyAdmin to enable Premium features
-- ============================================

-- Update orders table
ALTER TABLE orders 
ADD COLUMN IF NOT EXISTS order_number VARCHAR(50) UNIQUE AFTER id,
ADD COLUMN IF NOT EXISTS subtotal DECIMAL(10, 2) AFTER total_price,
ADD COLUMN IF NOT EXISTS tax DECIMAL(10, 2) DEFAULT 0 AFTER subtotal,
ADD COLUMN IF NOT EXISTS shipping_cost DECIMAL(10, 2) DEFAULT 0 AFTER tax,
ADD COLUMN IF NOT EXISTS payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending' AFTER payment_method,
ADD COLUMN IF NOT EXISTS notes TEXT AFTER shipping_address,
ADD COLUMN IF NOT EXISTS tracking_number VARCHAR(100) AFTER notes;

-- Update order_items table
ALTER TABLE order_items 
ADD COLUMN IF NOT EXISTS product_name VARCHAR(200) AFTER product_id,
ADD COLUMN IF NOT EXISTS total DECIMAL(10, 2) AFTER price;

-- Create payments table if not exists
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    user_id INT NOT NULL,
    transaction_id VARCHAR(100) UNIQUE,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
