<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

echo "=== EMAIL QUEUE DIAGNOSTICS ===\n\n";

// Check 1: Latest Failed Emails
echo "1. Latest Failed Emails in Queue:\n";
$sql = "SELECT id, to_email, subject, attempts, status, error_message, created_at 
        FROM email_queue 
        WHERE status = 'failed' 
        ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: {$row['id']} | To: {$row['to_email']} | Attempts: {$row['attempts']} | Error: {$row['error_message']} | Date: {$row['created_at']}\n";
    }
} else {
    echo "No failed emails found in the queue.\n";
}
echo "\n";

// Check 2: Latest Email Logs
echo "2. Latest Activity from email_log:\n";
$sql = "SELECT to_email, subject, status, method, timestamp 
        FROM email_log 
        ORDER BY timestamp DESC LIMIT 5";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "To: {$row['to_email']} | Status: {$row['status']} | Method: {$row['method']} | Info: {$row['subject']} | Date: {$row['timestamp']}\n";
    }
} else {
    echo "No logs found in email_log.\n";
}
echo "\n";

// Check 3: PHPMailer Presence
echo "3. PHPMailer Check:\n";
if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    echo "PHPMailer class is loaded.\n";
} else {
    echo "PHPMailer class is NOT loaded.\n";
}

// Check 4: SMTP Configuration
echo "\n4. SMTP Configuration (Masked Password):\n";
echo "Host: " . SMTP_HOST . "\n";
echo "Port: " . SMTP_PORT . "\n";
echo "User: " . SMTP_USER . "\n";
echo "Pass: " . (empty(SMTP_PASS) ? 'EMPTY' : 'HIDDEN (' . strlen(SMTP_PASS) . ' chars)') . "\n";
echo "From Name: " . FROM_NAME . "\n";
echo "From Email: " . FROM_EMAIL . "\n";

$conn->close();
?>
