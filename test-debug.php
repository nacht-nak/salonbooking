<?php
// Detailed Email System Debug Test
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

echo "=== EMAIL SYSTEM DEBUG TEST ===\n\n";

// Test 1: Database Connection
echo "Test 1: Database Connection\n";
if ($conn && !$conn->connect_error) {
    echo "✓ Database connected\n\n";
} else {
    echo "✗ Database error: " . $conn->connect_error . "\n\n";
    exit;
}

// Test 2: Check email tables exist
echo "Test 2: Check Tables\n";
$tables = ['email_queue', 'email_log'];
foreach ($tables as $table) {
    $sql = "SHOW TABLES LIKE '$table'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        echo "✓ Table '$table' exists\n";
    } else {
        echo "✗ Table '$table' NOT found\n";
    }
}
echo "\n";

// Test 3: Test direct PHP mail function
echo "Test 3: Direct PHP mail() Function\n";
ini_set('sendmail_from', FROM_EMAIL);
$test_email = 'johnreyboaquina@gmail.com';
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: " . FROM_NAME . " <" . FROM_EMAIL . ">\r\n";

$result = @mail($test_email, 'Test Email', '<h1>Test</h1>', $headers);
if ($result) {
    echo "✓ PHP mail() returned true\n";
    echo "✓ Email sent to: $test_email\n\n";
} else {
    echo "✗ PHP mail() returned false\n";
    echo "Note: On some systems, mail() queues emails. Check system logs.\n\n";
}

// Test 4: Insert into email_log
echo "Test 4: Insert into email_log\n";
$sql = "INSERT INTO email_log (to_email, subject, status, method, timestamp) 
        VALUES ('$test_email', 'Debug Test', 'test', 'CLI Test', NOW())";
if ($conn->query($sql)) {
    echo "✓ Successfully inserted into email_log\n";
    echo "  Insert ID: " . $conn->insert_id . "\n\n";
} else {
    echo "✗ Error inserting: " . $conn->error . "\n\n";
}

// Test 5: Insert into email_queue
echo "Test 5: Insert into email_queue\n";
$sql = "INSERT INTO email_queue (to_email, subject, body, priority, status, created_at, attempts) 
        VALUES ('$test_email', 'Queue Test', '<h1>Test</h1>', 'high', 'pending', NOW(), 0)";
if ($conn->query($sql)) {
    $queue_id = $conn->insert_id;
    echo "✓ Successfully inserted into email_queue\n";
    echo "  Queue ID: " . $queue_id . "\n\n";
    
    // Check what was inserted
    $result = $conn->query("SELECT * FROM email_queue WHERE id = $queue_id");
    if ($row = $result->fetch_assoc()) {
        echo "Verified queue entry:\n";
        echo "  To: " . $row['to_email'] . "\n";
        echo "  Status: " . $row['status'] . "\n";
        echo "  Priority: " . $row['priority'] . "\n";
    }
} else {
    echo "✗ Error inserting: " . $conn->error . "\n";
}

echo "\n=== ACCESS ADMIN DASHBOARD ===\n";
echo "http://localhost/salon_booking/admin/email-notifications.php\n";

$conn->close();
?>
