CREATE DATABASE IF NOT EXISTS tailormitra;
USE tailormitra;

-- Admin table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);
INSERT INTO admins (username, password_hash) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Tailors table (self registration allowed)
CREATE TABLE tailors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    pin_code VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Operations (15 as per your list)
CREATE TABLE operations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    operation_name VARCHAR(100) UNIQUE NOT NULL,
    current_rate DECIMAL(10,2) DEFAULT 0.00
);

INSERT INTO operations (operation_name) VALUES
('Collar make'),('Collar attach'),('Collar top stitch'),
('Cuff make'),('Cuff attach'),('Pocket hemming'),
('Pocket attach'),('Front placket make'),('Sleeve placket attach'),
('Shoulder join'),('Side seam join'),('Sleeve attach'),
('Sleeve close'),('Bottom hem'),('Button hole'),
('Button attach'),('Label attach'),('Thread trimming');

-- Attendance table
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tailor_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('Present','Absent') NOT NULL,
    FOREIGN KEY (tailor_id) REFERENCES tailors(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (tailor_id, attendance_date)
);

-- Production table
CREATE TABLE production (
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
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tailor_id) REFERENCES tailors(id),
    FOREIGN KEY (operation_id) REFERENCES operations(id)
);