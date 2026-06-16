<?php
// db.php
// This file connects the website to a MySQL database.
// In XAMPP, start Apache and MySQL, then open the website.

if (!class_exists('mysqli')) {
    die('MySQLi extension is not enabled. Please use XAMPP/WAMP/MAMP with MySQL enabled.');
}

$host = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'planemarket_db';

// First connection: no database selected yet. Used to create the database if it does not exist.
$conn = new mysqli($host, $dbUser, $dbPass);
if ($conn->connect_error) {
    die('Database connection failed. Start MySQL in XAMPP. Error: ' . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$conn->select_db($dbName);

// USERS TABLE: required by the assignment.
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'customer'
)");

// PRODUCTS TABLE: required fields: name, category, price, quantity.
$conn->query("CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    quantity INT NOT NULL
)");

// Insert demo users only when the table is empty.
$resultUsers = $conn->query('SELECT COUNT(*) AS total FROM users');
$rowUsers = $resultUsers->fetch_assoc();
if ((int)$rowUsers['total'] === 0) {
    $conn->query("INSERT INTO users (username, password, role) VALUES
        ('admin', 'admin123', 'admin'),
        ('Tedy', '1234', 'customer'),
        ('student', '1234', 'customer')
    ");
}

// Insert demo products only when the table is empty.
$resultProducts = $conn->query('SELECT COUNT(*) AS total FROM products');
$rowProducts = $resultProducts->fetch_assoc();
if ((int)$rowProducts['total'] === 0) {
    $conn->query("INSERT INTO products (name, category, price, quantity) VALUES
        ('Mini Jet', 'Private Plane', 1200000.00, 4),
        ('Sky Cruiser', 'Passenger Plane', 3500000.00, 2),
        ('Cargo Falcon', 'Cargo Plane', 2800000.00, 3),
        ('Vintage Flyer', 'Classic Plane', 850000.00, 5)
    ");
}
?>
