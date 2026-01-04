-- Database: topup_game_store
CREATE DATABASE IF NOT EXISTS topup_game_store;
USE topup_game_store;

-- Tabel Users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Categories (Kategori Game)
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Products (Produk Voucher/Diamond)
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Tabel Cart
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    player_id VARCHAR(100),
    server_id VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Tabel Transactions
CREATE TABLE transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Transaction Details
CREATE TABLE transaction_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    transaction_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200),
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    player_id VARCHAR(100),
    server_id VARCHAR(100),
    FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert Admin Default
INSERT INTO users (username, email, password, full_name, role) VALUES 
('admin', 'admin@topup.com', MD5('admin123'), 'Administrator', 'admin');

-- Insert Sample Categories
INSERT INTO categories (name, description, image) VALUES 
('Mobile Legends', 'Top up diamond Mobile Legends dengan harga murah dan proses cepat', 'mobile-legends.jpg'),
('Free Fire', 'Beli diamond Free Fire murah dan aman', 'free-fire.jpg'),
('PUBG Mobile', 'Top up UC PUBG Mobile instant', 'pubg.jpg'),
('Genshin Impact', 'Genesis Crystal Genshin Impact', 'genshin.jpg');

-- Insert Sample Products
INSERT INTO products (category_id, name, description, price, stock, image) VALUES 
(1, '50 Diamond ML', '50 Diamond Mobile Legends', 15000, 100, 'ml-50.jpg'),
(1, '100 Diamond ML', '100 Diamond Mobile Legends', 28000, 100, 'ml-100.jpg'),
(1, '250 Diamond ML', '250 Diamond Mobile Legends + 3 Bonus', 68000, 100, 'ml-250.jpg'),
(1, '500 Diamond ML', '500 Diamond Mobile Legends + 10 Bonus', 135000, 100, 'ml-500.jpg'),
(2, '50 Diamond FF', '50 Diamond Free Fire', 8000, 100, 'ff-50.jpg'),
(2, '100 Diamond FF', '100 Diamond Free Fire', 15000, 100, 'ff-100.jpg'),
(2, '500 Diamond FF', '500 Diamond Free Fire', 70000, 100, 'ff-500.jpg'),
(3, '60 UC PUBG', '60 UC PUBG Mobile', 16000, 100, 'pubg-60.jpg'),
(3, '325 UC PUBG', '325 UC PUBG Mobile', 85000, 100, 'pubg-325.jpg'),
(4, '60 Genesis Crystal', '60 Genesis Crystal Genshin Impact', 16000, 100, 'genshin-60.jpg'),
(4, '330 Genesis Crystal', '330 Genesis Crystal Genshin Impact', 85000, 100, 'genshin-330.jpg');