<?php
// Test Email Notification System
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

echo "=== SALON BOOKING EMAIL NOTIFICATION TEST ===\n\n";

// Force use of PHP mail function
echo "Testing email sending...\n\n";

// Test email
$test_email = 'johnreyboaquina@gmail.com';
$subject = 'Salon Booking System - Notification Test';
$body = '<h2>Email Notification System Test</h2>
<p>This is a test of your email notification system.</p>
<p><strong>System Info:</strong></p>
<ul>
    <li>Salon: ' . SALON_NAME . '</li>
    <li>Email: ' . SALON_EMAIL . '</li>
    <li>Test Time: ' . date('Y-m-d H:i:s') . '</li>
</ul>
<p>If you received this email, your email notification system is working!</p>';

// Try to send email using the queue system
if (queueEmail($test_email, $subject, $body, 'high')) {
    echo "✓ Email queued successfully!\n";
    echo "✓ Email processing initiated\n\n";
    
    // Check queue status
    $sql = "SELECT * FROM email_queue WHERE to_email = '$test_email' ORDER BY id DESC LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        echo "Queue Status:\n";
        echo "  - To: " . $row['to_email'] . "\n";
        echo "  - Status: " . $row['status'] . "\n";
        echo "  - Attempts: " . $row['attempts'] . "\n";
        echo "  - Created: " . $row['created_at'] . "\n";
        
        if ($row['status'] === 'sent') {
            echo "  - Sent: " . $row['sent_at'] . "\n";
            echo "\n✓ EMAIL SENT SUCCESSFULLY!\n";
        } else if ($row['status'] === 'pending') {
            echo "\n⚠ Email is pending - using fallback method\n";
        }
    }
    
    // Check email log
    echo "\nEmail Log:\n";
    $sql = "SELECT * FROM email_log WHERE to_email = '$test_email' ORDER BY timestamp DESC LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        echo "  - Status: " . $row['status'] . "\n";
        echo "  - Method: " . $row['method'] . "\n";
        echo "  - Timestamp: " . $row['timestamp'] . "\n";
    }
} else {
    echo "✗ Failed to queue email\n";
}

echo "\n=== ACCESS ADMIN DASHBOARD ===\n";
echo "Visit: http://localhost/salon_booking/admin/email-notifications.php\n";
echo "To view email activity and test sending\n";

$conn->close();
?>
