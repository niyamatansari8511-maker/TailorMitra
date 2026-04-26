<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'tailormitra';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

$conn->query("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL
)");
$admin_hash = password_hash('Tailor@123', PASSWORD_DEFAULT);
// FIX: Use ON DUPLICATE KEY UPDATE to ensure correct hash
$conn->query("INSERT INTO admins (username, password_hash) VALUES ('admin', '$admin_hash') ON DUPLICATE KEY UPDATE password_hash = '$admin_hash'");

$conn->query("CREATE TABLE IF NOT EXISTS tailors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    pin_code VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS operations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    operation_name VARCHAR(100) UNIQUE NOT NULL,
    current_rate DECIMAL(10,2) DEFAULT 0.00
)");
$conn->query("INSERT IGNORE INTO operations (operation_name) VALUES 
('Collar make'),('Collar attach'),('Collar top stitch'),
('Cuff make'),('Cuff attach'),('Pocket hemming'),
('Pocket attach'),('Front placket make'),('Sleeve placket attach'),
('Shoulder join'),('Side seam join'),('Sleeve attach'),
('Sleeve close'),('Bottom hem'),('Button hole'),
('Button attach'),('Label attach'),('Thread trimming')");

$conn->query("CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tailor_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('Present','Absent') NOT NULL,
    FOREIGN KEY (tailor_id) REFERENCES tailors(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (tailor_id, attendance_date)
)");

$conn->query("CREATE TABLE IF NOT EXISTS production (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tailor_id INT NOT NULL,
    operation_id INT NOT NULL,
    quantity INT NOT NULL,
    rate_at_time DECIMAL(10,2) NOT NULL,
    company_name VARCHAR(100),
    colour VARCHAR(50),
    style VARCHAR(100),
    product_code VARCHAR(100),
    production_date DATE NOT NULL,
    FOREIGN KEY (tailor_id) REFERENCES tailors(id),
    FOREIGN KEY (operation_id) REFERENCES operations(id)
)");
?>