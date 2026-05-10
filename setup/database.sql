-- Create database if not exists
CREATE DATABASE IF NOT EXISTS managemembers;

-- Use the database
USE managemembers;

-- Create registration table for members
CREATE TABLE IF NOT EXISTS registration (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(50) NOT NULL,
    lastName VARCHAR(50) NOT NULL,
    Gender VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    number VARCHAR(20) NOT NULL,
    joinDate DATE,
    status VARCHAR(20) DEFAULT 'Active',
    fees DECIMAL(10, 2),
    membershipType VARCHAR(50),
    membershipDuration INT
);

-- Create staff registration table
CREATE TABLE IF NOT EXISTS staffregistration (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(50) NOT NULL,
    lastName VARCHAR(50) NOT NULL,
    Gender VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    number VARCHAR(20) NOT NULL,
    role VARCHAR(50),
    joinDate DATE,
    salary DECIMAL(10, 2),
    status VARCHAR(20) DEFAULT 'Active'
);

-- Create equipment table
CREATE TABLE IF NOT EXISTS equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type VARCHAR(50) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    totalValue DECIMAL(10, 2),
    `condition` VARCHAR(50),
    purchaseDate DATE,
    maintenanceDate DATE
);

-- Create trainers table
CREATE TABLE IF NOT EXISTS trainers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(50) NOT NULL,
    lastName VARCHAR(50) NOT NULL,
    Gender VARCHAR(20) NOT NULL,
    specialization VARCHAR(100),
    experience VARCHAR(50),
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    salary DECIMAL(10, 2),
    status VARCHAR(20) DEFAULT 'Active'
);

-- Create schedules table
CREATE TABLE IF NOT EXISTS schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    className VARCHAR(100) NOT NULL,
    trainer VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    startTime TIME NOT NULL,
    endTime TIME NOT NULL,
    capacity INT,
    fee DECIMAL(10, 2),
    description TEXT
);

-- Create attendance table
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    memberId INT NOT NULL,
    memberName VARCHAR(100) NOT NULL,
    checkInTime DATETIME NOT NULL,
    checkOutTime DATETIME,
    FOREIGN KEY (memberId) REFERENCES registration(id) ON DELETE CASCADE
);

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@divagym.com', '$2y$10$56Jv5qNLUdNXNo9t6g5kG.QJv5lRf3LS.6t3EWI1QCxHvN5jO7NzK', 'admin')
ON DUPLICATE KEY UPDATE username = 'admin'; 