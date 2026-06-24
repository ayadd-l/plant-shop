-- ============================================
-- Bloom Bazaar — Database Schema
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS myshop;
USE myshop;

-- Users Table
CREATE TABLE users (
  user_id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  fullname VARCHAR(255) DEFAULT NULL,
  phone VARCHAR(50) DEFAULT NULL,
  address TEXT DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP(),
  role ENUM('admin','user') DEFAULT 'user',
  PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products Table
CREATE TABLE products (
  product_id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(100),
  price DECIMAL(10,2),
  description TEXT,
  image VARCHAR(255),
  stock_quantity INT(11) DEFAULT 5,
  PRIMARY KEY (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders Table
CREATE TABLE orders (
  order_id INT(11) NOT NULL AUTO_INCREMENT,
  user_id INT(11) NOT NULL,
  name VARCHAR(255) NOT NULL,
  address TEXT NOT NULL,
  payment_method VARCHAR(100) NOT NULL,
  order_date DATETIME DEFAULT CURRENT_TIMESTAMP(),
  status VARCHAR(50) DEFAULT 'Pending',
  PRIMARY KEY (order_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order Items Table
CREATE TABLE order_items (
  order_item_id INT(11) NOT NULL AUTO_INCREMENT,
  order_id INT(11) NOT NULL,
  product_id INT(11) NOT NULL,
  quantity INT(11) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (order_item_id),
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contact Messages Table
CREATE TABLE contact_messages (
  id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP(),
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- SAMPLE DATA
-- ============================================

-- INSERT Users
-- NOTE: Passwords are hashed using PHP's password_hash(). 
-- To generate a new hash, use: php -r "echo password_hash('yourpassword', PASSWORD_DEFAULT);"
-- Default passwords: admin => 'admin123', user => 'user123'
INSERT INTO users (username, password, email, role) VALUES
('admin', '$2y$10$TUKONl.bh/FrQwI0sPiHSOxUlSZvC1lLQNyL6Q3uxQYKUiUQYj3qm', 'admin@bloombazaar.com', 'admin'),
('user', '$2y$10$zjS7g9iqCuM8ksSTJibpOOOF8YZt9YsIR5XBfq5HN8qSsTlgTDG0G', 'user@bloombazaar.com', 'user');

-- INSERT Products (Generalized flower shop products)
INSERT INTO products (name, price, description, image, stock_quantity) VALUES
('Purple Elegance Bouquet', 450.00, 'A stunning arrangement of deep purple blooms, perfect for special occasions. Each flower is hand-selected for quality and freshness.', 'img/product3.jpg', 5),
('Golden Sunset Arrangement', 500.00, 'Warm golden and amber flowers arranged in an elegant display. Brings warmth and beauty to any room.', 'img/product4.jpg', 5),
('Tropical Paradise Mix', 600.00, 'An exotic collection of vibrant tropical flowers sourced from the finest gardens. A true masterpiece of color and fragrance.', 'img/product5.jpg', 5),
('Classic Rose Collection', 400.00, 'Timeless roses in a variety of rich colors. Perfect for expressing love, gratitude, or celebration.', 'img/product6.jpg', 5),
('Spring Blossom Bundle', 300.00, 'A cheerful mix of seasonal spring flowers. Bright, fresh, and guaranteed to bring a smile.', 'img/product7.jpg', 5);

-- INSERT Orders
INSERT INTO orders (user_id, name, address, payment_method, order_date, status) VALUES
(1, 'Admin', 'Sulaimani, Kurdistan', 'PayPal', '2025-05-23 00:54:00', 'Pending');

-- INSERT Order Items
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 2, 1, 500.00);

-- INSERT Contact Messages
INSERT INTO contact_messages (name, email, message) VALUES
('Sara Ahmed', 'sara@example.com', 'Hi, I would like to know about delivery options.'),
('Karwan Ali', 'karwan@example.com', 'Great product selection! Keep up the good work.');