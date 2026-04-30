<?php
// Temporary error reporting to fix the blank white screen
error_reporting(E_ALL);
ini_set('display_errors', 1);

date_default_timezone_set('Asia/Manila');
// Security Headers: Disable caching for sensitive data
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");

// Database Configuration (Supports Railway.app and Local)
define('DB_HOST', getenv('MYSQLHOST') ?: 'localhost');
define('DB_USER', getenv('MYSQLUSER') ?: 'root');
define('DB_PASS', getenv('MYSQLPASSWORD') ?: '');
define('DB_NAME', getenv('MYSQLDATABASE') ?: 'salon_booking');
define('DB_PORT', getenv('MYSQLPORT') ?: 3306);

// Create Database Connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Database Connection Error: " . $e->getMessage());
}

// Load settings from database
$db_settings = [];
$result = $conn->query("SELECT setting_key, setting_value FROM settings");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $db_settings[$row['setting_key']] = $row['setting_value'];
    }
}

// Email Configuration
define('SMTP_HOST', $db_settings['smtp_host'] ?? 'smtp.gmail.com');
define('SMTP_PORT', $db_settings['smtp_port'] ?? 587);
define('SMTP_USER', $db_settings['smtp_user'] ?? 'johnreyboaquina@gmail.com');

// Read SMTP password from database or environment variable
$db_smtp_pass = $db_settings['smtp_pass'] ?? '';
if (empty($db_smtp_pass)) {
    // Fallback to env or .env
    $db_smtp_pass = getenv('SALON_SMTP_PASS') ?: getenv('SMTP_PASS');
    if (!$db_smtp_pass) {
        $env_file = __DIR__ . '/../.env';
        if (file_exists($env_file)) {
            $lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0)
                    continue;
                if (strpos($line, '=') !== false) {
                    list($key, $val) = array_map('trim', explode('=', $line, 2));
                    if ($key === 'SALON_SMTP_PASS') {
                        $db_smtp_pass = $val;
                        break;
                    }
                }
            }
        }
    }
}
define('SMTP_PASS', $db_smtp_pass ?: '');

// Google OAuth2 credentials (optional)
define('GOOGLE_CLIENT_ID', $db_settings['google_client_id'] ?? getenv('GOOGLE_CLIENT_ID') ?: '');
define('GOOGLE_CLIENT_SECRET', $db_settings['google_client_secret'] ?? getenv('GOOGLE_CLIENT_SECRET') ?: '');
define('GOOGLE_REFRESH_TOKEN', $db_settings['google_refresh_token'] ?? getenv('GOOGLE_REFRESH_TOKEN') ?: '');

define('FROM_EMAIL', $db_settings['from_email'] ?? 'johnreyboaquina@gmail.com');
define('FROM_NAME', $db_settings['from_name'] ?? 'Salon Booking System');

// Salon Information
define('SALON_NAME', $db_settings['salon_name'] ?? 'Premium Salon');
define('SALON_EMAIL', $db_settings['salon_email'] ?? 'infoabing@salon.com');
define('SALON_PHONE', $db_settings['salon_phone'] ?? '+ 63945-479-1000');
define('SALON_ADDRESS', $db_settings['salon_address'] ?? '');

// Hero Slider Settings
define('HERO_SLIDE_1', $db_settings['hero_slide_1'] ?? 'https://images.unsplash.com/photo-1560066984-138dadb4c035?q=80&w=1920&auto=format&fit=crop');
define('HERO_SLIDE_2', $db_settings['hero_slide_2'] ?? 'images/logo12.png');
define('HERO_SLIDE_3', $db_settings['hero_slide_3'] ?? 'https://images.unsplash.com/photo-1562322140-8baeececf3df?q=80&w=1920&auto=format&fit=crop');
define('SALON_NAME_TOP', $db_settings['salon_name_top'] ?? "ABBING'S");
define('SALON_NAME_BOTTOM', $db_settings['salon_name_bottom'] ?? "SALON");

// Session Configuration
session_start();

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1); // Temporarily set to 1 for debugging
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../errors.log');
?>