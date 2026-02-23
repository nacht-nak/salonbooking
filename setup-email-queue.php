<?php
/**
 * Creates email tables if they don't exist
 * Run this script once to set up the email system
 */

require_once __DIR__ . '/includes/config.php';

// Create email queue table
$sql1 = "CREATE TABLE IF NOT EXISTS email_queue (
    id INT PRIMARY KEY AUTO_INCREMENT,
    to_email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    body LONGTEXT NOT NULL,
    priority ENUM('low', 'normal', 'high') DEFAULT 'normal',
    status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    attempts INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sent_at TIMESTAMP NULL,
    error_message TEXT,
    INDEX idx_status (status),
    INDEX idx_created (created_at),
    INDEX idx_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

// Create email log table
$sql2 = "CREATE TABLE IF NOT EXISTS email_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    to_email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    status VARCHAR(50),
    method VARCHAR(100),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_to_email (to_email),
    INDEX idx_timestamp (timestamp),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$success = true;

if ($conn->query($sql1)) {
    echo "✓ Email queue table created/verified\n";
} else {
    echo "✗ Error with email queue table: " . $conn->error . "\n";
    $success = false;
}

if ($conn->query($sql2)) {
    echo "✓ Email log table created/verified\n";
} else {
    echo "✗ Error with email log table: " . $conn->error . "\n";
    $success = false;
}

if ($success) {
    echo "\n✓ Email system setup complete!\n";
} else {
    echo "\n✗ Some tables failed to create\n";
}

$conn->close();
?>
