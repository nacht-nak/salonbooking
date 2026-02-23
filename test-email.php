<?php
// Email Configuration Test Script with Detailed Logging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

echo "=== GMAIL EMAIL TEST ===\n";
echo "Testing Gmail SMTP Configuration\n\n";

// Check PHPMailer
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    echo "✓ PHPMailer library found\n";
    require __DIR__ . '/vendor/autoload.php';
    
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer();
        
        // Gmail SMTP Configuration with STARTTLS
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        $mail->Timeout = 10;
        
        // Disable SSL verification for development
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        
        // Enable debug output
        $mail->SMTPDebug = 2;
        
        echo "\nConfiguration:\n";
        echo "  - Host: " . SMTP_HOST . "\n";
        echo "  - Port: " . SMTP_PORT . "\n";
        echo "  - User: " . SMTP_USER . "\n";
        echo "  - Security: STARTTLS\n";
        echo "  - From: " . FROM_EMAIL . "\n\n";
        
        // Email details
        $test_email = 'johnreyboaquina@gmail.com';
        $mail->setFrom(FROM_EMAIL, FROM_NAME);
        $mail->addAddress($test_email);
        $mail->isHTML(true);
        $mail->Subject = 'Salon Booking Test - ' . date('Y-m-d H:i:s');
        $mail->Body = '<h2>Email Notification Test</h2>
<p>If you received this email, your Gmail notifications are working!</p>
<p><strong>Details:</strong></p>
<ul>
    <li>Test sent at: ' . date('Y-m-d H:i:s') . '</li>
    <li>System: Salon Booking System</li>
    <li>Server: ' . gethostname() . '</li>
</ul>';
        $mail->CharSet = 'UTF-8';
        
        echo "Attempting to send test email...\n\n";
        
        if ($mail->send()) {
            echo "✓ EMAIL SENT SUCCESSFULLY!\n";
            echo "✓ Check johnreyboaquina@gmail.com for the test email\n";
            echo "✓ Gmail notifications are working!\n";
        } else {
            echo "✗ GMAIL SEND FAILED\n";
            echo "Error: " . $mail->ErrorInfo . "\n\n";
            echo "This is likely because:\n";
            echo "1. 'bluefingerz' is NOT a valid Gmail App Password\n";
            echo "2. Gmail requires a 16-character app password from:\n";
            echo "   https://myaccount.google.com/apppasswords\n\n";
            echo "Trying fallback PHP mail() function...\n";
            
            if (sendEmailViaPhp($test_email, 'Backup Test', '<h1>Fallback Test</h1>')) {
                echo "✓ PHP mail() fallback worked\n";
            } else {
                echo "✗ PHP mail() also failed\n";
                echo "Email system needs configuration\n";
            }
        }
    } catch (Exception $e) {
        echo "✗ EXCEPTION: " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ PHPMailer not found\n";
    echo "Run: php composer.phar install\n";
}

echo "\n=== EMAIL QUEUE STATUS ===\n";
$sql = "SELECT status, COUNT(*) as count FROM email_queue GROUP BY status";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['status'] . ": " . $row['count'] . " emails\n";
    }
}

echo "\n=== ADMIN DASHBOARD ===\n";
echo "View all emails: http://localhost/salon_booking/admin/email-notifications.php\n";
?>

