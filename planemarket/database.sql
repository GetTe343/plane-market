CREATE DATABASE IF NOT EXISTS planemarket_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE planemarket_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'customer'
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    quantity INT NOT NULL
);

INSERT INTO users (username, password, role) VALUES
('admin', 'admin123', 'admin'),
('Tedy', '1234', 'customer'),
('student', '1234', 'customer')
ON DUPLICATE KEY UPDATE username = username;

INSERT INTO products (name, category, price, quantity) VALUES
('Mini Jet', 'Private Plane', 1200000.00, 4),
('Sky Cruiser', 'Passenger Plane', 3500000.00, 2),
('Cargo Falcon', 'Cargo Plane', 2800000.00, 3),
('Vintage Flyer', 'Classic Plane', 850000.00, 5);
