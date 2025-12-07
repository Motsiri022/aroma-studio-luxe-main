-- The Aroma Studio Database Schema
-- MySQL Database Setup

CREATE DATABASE IF NOT EXISTS aroma_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aroma_studio;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    postal_code VARCHAR(20),
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    original_price DECIMAL(10, 2),
    description TEXT NOT NULL,
    long_description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    category ENUM('men', 'women', 'unisex') NOT NULL,
    notes JSON,
    size VARCHAR(50) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    featured TINYINT(1) DEFAULT 0,
    is_new TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_featured (featured),
    INDEX idx_new (is_new)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    user_id INT,
    total DECIMAL(10, 2) NOT NULL,
    shipping DECIMAL(10, 2) NOT NULL DEFAULT 0,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    email VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_order_number (order_number),
    INDEX idx_user_id (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Newsletter Subscribers Table
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Sample Admin User (password: admin123)
INSERT INTO users (first_name, last_name, email, password, is_admin) VALUES
('Admin', 'User', 'admin@thearomastudio.co.za', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Insert Sample Products
INSERT INTO products (name, brand, price, original_price, description, long_description, image, category, notes, size, stock, featured, is_new) VALUES
('Asad', 'Lattafa', 350.00, NULL, 'A bold and sophisticated fragrance with oriental undertones', 'Asad by Lattafa is a magnificent oriental fragrance that embodies strength and sophistication. This powerful scent opens with a burst of black pepper and pineapple, leading to a heart of iris and patchouli. The base reveals rich notes of vanilla, benzoin, and amber, creating an unforgettable trail of luxury.', 'assets/images/products/asad.jpg', 'men', '{"top": ["Black Pepper", "Pineapple", "Tobacco"], "middle": ["Iris", "Patchouli", "Dry Wood"], "base": ["Vanilla", "Benzoin", "Amber", "Coffee"]}', '100ml', 8, 1, 0),

('Vigorous Pour Homme', 'Fragrance World', 280.00, NULL, 'Fresh aquatic notes blended with Mediterranean herbs', 'Vigorous Pour Homme is a refreshing aquatic fragrance inspired by the Mediterranean sea. The opening bursts with citrus and sea notes, while the heart reveals aromatic herbs and jasmine. The dry down presents a sophisticated blend of woody notes and amber.', 'assets/images/products/vigorous.jpg', 'men', '{"top": ["Bergamot", "Sea Notes", "Grapefruit"], "middle": ["Jasmine", "Rosemary", "Geranium"], "base": ["Cedar", "Amber", "Musk"]}', '100ml', 12, 0, 1),

('Invincible Aqua', 'Fragrance World', 250.00, NULL, 'A victorious scent with fresh and spicy accords', 'Invincible Aqua captures the essence of victory and success. This dynamic fragrance opens with invigorating grapefruit and neroli, transitions through a heart of aromatic herbs, and settles into a powerful base of vetiver and guaiac wood.', 'assets/images/products/invincible.jpg', 'men', '{"top": ["Grapefruit", "Neroli", "Mandarin"], "middle": ["Hedione", "Artemisia", "Pepper"], "base": ["Vetiver", "Guaiac Wood", "Ambroxan"]}', '100ml', 5, 0, 0),

('Sublime', 'Badee Al Oud', 320.00, 380.00, 'A rich oriental masterpiece with fruity undertones', 'Sublime by Badee Al Oud is an exquisite oriental fragrance that tells a story of opulence. Opening with luscious raspberry and saffron, it unveils a heart of Bulgarian rose and jasmine. The base is an addictive blend of oud, vanilla, and sandalwood.', 'assets/images/products/sublime.jpg', 'women', '{"top": ["Raspberry", "Saffron", "Bergamot"], "middle": ["Rose", "Jasmine", "Peony"], "base": ["Oud", "Vanilla", "Sandalwood", "Musk"]}', '100ml', 3, 1, 0),

('Khamrah', 'Lattafa', 300.00, NULL, 'An intoxicating blend of spices and sweet amber', 'Khamrah by Lattafa is an intoxicating elixir that captivates the senses. This gourmand-oriental fragrance opens with cinnamon and nutmeg, weaving through a heart of praline and dates. The base is a warm embrace of vanilla, tonka, and benzoin.', 'assets/images/products/khamrah.jpg', 'unisex', '{"top": ["Cinnamon", "Nutmeg", "Bergamot"], "middle": ["Praline", "Dates", "Tuberose"], "base": ["Vanilla", "Tonka Bean", "Benzoin", "Myrrh"]}', '50ml', 15, 1, 1),

('Najdia', 'Lattafa', 300.00, NULL, 'A modern aromatic fragrance with woody elegance', 'Najdia by Lattafa is a sophisticated aromatic fragrance that embodies modern elegance. The opening sparkles with fresh citrus and lavender, leading to a heart of geranium and sage. The dry down reveals a refined base of patchouli, vetiver, and amber.', 'assets/images/products/najdia.jpg', 'men', '{"top": ["Lemon", "Lavender", "Apple"], "middle": ["Geranium", "Sage", "Violet Leaf"], "base": ["Patchouli", "Vetiver", "Amber"]}', '100ml', 7, 0, 0),

('Oud Al Layl', 'Ard Al Zaafaran', 350.00, NULL, 'A nocturnal oud experience with rich oriental notes', 'Oud Al Layl translates to "Oud of the Night" and truly captures the mystery of Arabian nights. This luxurious fragrance opens with saffron and rose, reveals a heart of premium oud and sandalwood, and closes with a base of amber and musk.', 'assets/images/products/oud-al-layl.jpg', 'unisex', '{"top": ["Saffron", "Rose", "Bergamot"], "middle": ["Oud", "Sandalwood", "Cedar"], "base": ["Amber", "Musk", "Vanilla", "Leather"]}', '100ml', 4, 1, 0);
