CREATE DATABASE IF NOT EXISTS salon_booking;
USE salon_booking;

-- Drop existing tables (for fresh setup)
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
    last_login TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_username (username)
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
    INDEX idx_client_email (client_email),
    INDEX idx_service_id (service_id)
);

-- Insert Default Admin (password: admin123)
-- To generate your own: Use online bcrypt generator or PHP: password_hash('your_password', PASSWORD_BCRYPT)
INSERT INTO admins (username, email, password_hash, full_name, phone, role, is_active) 
VALUES ('admin', 'admin@salon.com', '$2y$10$gKVJu7k.QZGjBN7t0QgKLORy4lEJqN5iJdN4.f0G0Bq0P2P7QZ7Uy', 'Admin User', '+1234567890', 'admin', 1);

-- Insert Sample Services
INSERT INTO services (name, description, duration, price, category, is_active) VALUES
('Hair Cut', 'Professional hair cutting service with consultation', 30, 25.00, 'Hair', 1),
('Hair Coloring', 'Full head color treatment with premium products', 60, 60.00, 'Hair', 1),
('Hair Styling', 'Professional styling for special occasions', 45, 45.00, 'Hair', 1),
('Manicure', 'Professional nail care and polish application', 45, 35.00, 'Nails', 1),
('Pedicure', 'Premium foot care and nail treatment', 45, 40.00, 'Nails', 1),
('Gel Manicure', 'Long-lasting gel nail treatment', 60, 50.00, 'Nails', 1),
('Facial Treatment', 'Complete facial rejuvenation and cleansing', 60, 75.00, 'Facial', 1),
('Acne Facial', 'Specialized acne treatment facial', 45, 55.00, 'Facial', 1),
('Anti-Aging Facial', 'Advanced anti-aging treatment', 60, 85.00, 'Facial', 1),
('Hair Spa', 'Deep conditioning and scalp treatment', 45, 50.00, 'Hair', 1),
('Eyebrow Threading', 'Professional eyebrow shaping and threading', 20, 15.00, 'Threading', 1),
('Eyelash Extensions', 'Semi-permanent eyelash extension application', 60, 70.00, 'Extensions', 1),
('Bridal Package', 'Complete bridal makeup and hair styling', 120, 200.00, 'Bridal', 1),
('Waxing - Full Body', 'Complete body waxing service', 90, 120.00, 'Waxing', 1),
('Massage Therapy', 'Relaxing full-body massage', 60, 65.00, 'Massage', 1);

-- Create indexes for performance optimization
CREATE INDEX idx_booking_service ON bookings(service_id, booking_date);
CREATE INDEX idx_created_at ON bookings(created_at);
CREATE INDEX idx_admin_role ON admins(role);

-- Set session timeout
SET SESSION sql_mode='STRICT_TRANS_TABLES';
