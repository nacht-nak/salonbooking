-- Salon Booking Management System Database Schema

-- Create Database (if it doesn't exist)
CREATE DATABASE IF NOT EXISTS salon_booking;
USE salon_booking;

-- Drop existing tables (if they exist) for fresh setup
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS admins;

-- Create Admins Table
CREATE TABLE admins (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin', 'staff') DEFAULT 'staff',
    is_active TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Create Services Table
CREATE TABLE services (
    service_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    duration INT NOT NULL COMMENT 'Duration in minutes',
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50),
    is_active TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_active (is_active)
);

-- Create Bookings Table
CREATE TABLE bookings (
    booking_id INT PRIMARY KEY AUTO_INCREMENT,
    client_name VARCHAR(100) NOT NULL,
    client_email VARCHAR(100) NOT NULL,
    client_phone VARCHAR(20) NOT NULL,
    service_id INT NOT NULL,
    booking_date DATETIME NOT NULL,
    status ENUM('confirmed', 'completed', 'cancelled') DEFAULT 'confirmed',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(service_id),
    INDEX idx_status (status),
    INDEX idx_booking_date (booking_date),
    INDEX idx_client_email (client_email)
);

-- Insert Sample Admin (password: admin123 - bcrypt hashed)
-- To generate: password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO admins (username, email, password_hash, full_name, phone, role, is_active) 
VALUES ('admin', 'admin@salon.com', '$2y$10$abc123...', 'Admin User', '+1234567890', 'admin', 1);

-- Insert Sample Services
INSERT INTO services (name, description, duration, price, category, is_active) VALUES
('Hair Cut', 'Professional hair cutting service', 30, 25.00, 'Hair', 1),
('Hair Coloring', 'Full head color treatment', 60, 60.00, 'Hair', 1),
('Manicure', 'Nail care and polish', 45, 35.00, 'Nails', 1),
('Pedicure', 'Foot care and nail polish', 45, 40.00, 'Nails', 1),
('Facial Treatment', 'Complete facial rejuvenation', 60, 75.00, 'Facial', 1),
('Hair Spa', 'Deep conditioning treatment', 45, 50.00, 'Hair', 1),
('Eyebrow Threading', 'Eyebrow shaping and threading', 20, 15.00, 'Threading', 1),
('Bridal Package', 'Complete bridal makeup and hair', 120, 200.00, 'Bridal', 1);

-- Create indexes for performance
CREATE INDEX idx_booking_date ON bookings(booking_date);
CREATE INDEX idx_service_id ON bookings(service_id);
CREATE INDEX idx_created_at ON bookings(created_at);
