-- Kokobap Web System Database Setup
-- This is a demonstration database for educational purposes
-- Created for a 2nd-year BSIT Web Development school project

-- Create database
CREATE DATABASE IF NOT EXISTS kokobap_db;
USE kokobap_db;

-- Users table - stores customer and admin accounts
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100),
  role ENUM('customer', 'admin') DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table - stores food items available in the shop
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255),
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table - stores customer orders
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT DEFAULT 1,
  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert sample product data for demonstration
INSERT INTO products (name, price, image, description) VALUES
('Bulgogi', 120.00, 'BULGOGI.jpg', 'Korean-style marinated beef with savory sauce'),
('Spam Rice', 90.00, 'SPAM.jpg', 'Classic spam on steamed rice with Korean seasonings'),
('Kani Roll', 75.00, 'KANI.jpg', 'Fresh crab stick sushi roll with vegetables');


-- Insert sample admin account (password should be hashed in production)
-- Username: admin, Password: admin123 (for demo only)
INSERT INTO users (username, password, email, role) VALUES
('admin', 'admin123', 'admin@kokobap.com', 'admin');

-- Insert sample customer account (password should be hashed in production)
-- Username: customer, Password: customer123 (for demo only)
INSERT INTO users (username, password, email, role) VALUES
('customer', 'customer123', 'customer@example.com', 'customer');

-- Display confirmation message
SELECT 'Database setup completed successfully!' AS Status;
SELECT 'Sample products added to database' AS Info;
SELECT 'Admin login - username: admin, password: admin123' AS Admin_Credentials;
SELECT 'Customer login - username: customer, password: customer123' AS Customer_Credentials;
