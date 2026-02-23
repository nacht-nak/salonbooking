<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$limit = 20;

// Reset a batch of failed emails back to pending for retry
$sql = "UPDATE email_queue SET attempts = 0, status = 'pending', error_message = NULL WHERE status = 'failed' ORDER BY created_at ASC LIMIT $limit";
if ($conn->query($sql)) {
    echo "Reset up to $limit failed emails to pending.\n";
} else {
    echo "Failed to reset emails: " . $conn->error . "\n";
}

// Process pending emails
echo "Processing pending emails...\n";
processPendingEmails();

// Show summary
$sql = "SELECT status, COUNT(*) as cnt FROM email_queue GROUP BY status";
$res = $conn->query($sql);
while ($row = $res->fetch_assoc()) {
    echo $row['status'] . ": " . $row['cnt'] . "\n";
}

$conn->close();
?>