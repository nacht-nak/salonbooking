<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'salon_booking');

// Email Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'johnreyboaquina@gmail.com');

// Read SMTP password from environment variable for security.
// Priority: SALON_SMTP_PASS -> SMTP_PASS (legacy)
// Allow loading from a local .env file (project root) when environment variable is not set
$env_smtp_pass = getenv('SALON_SMTP_PASS') ?: getenv('SMTP_PASS');
if (!$env_smtp_pass) {
    $env_file = __DIR__ . '/../.env';
    if (file_exists($env_file)) {
        $lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue;
            if (strpos($line, '=') !== false) {
                list($key, $val) = array_map('trim', explode('=', $line, 2));
                if ($key === 'SALON_SMTP_PASS') {
                    $env_smtp_pass = $val;
                    break;
                }
            }
        }
    }
}
define('SMTP_PASS', $env_smtp_pass ?: '');

// Google OAuth2 credentials (optional) - set these as env vars or in .env
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '');
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');
define('GOOGLE_REFRESH_TOKEN', getenv('GOOGLE_REFRESH_TOKEN') ?: '');

define('FROM_EMAIL', 'johnreyboaquina@gmail.com');
define('FROM_NAME', 'Salon Booking System');

// Salon Information
define('SALON_NAME', 'Premium Salon');
define('SALON_EMAIL', 'infoabing@salon.com');
define('SALON_PHONE', '+ 63945-479-1000');

// Create Database Connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Database Connection Error: " . $e->getMessage());
}

// Session Configuration
session_start();

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 0); // Set to 0 in production
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../errors.log');
?>
