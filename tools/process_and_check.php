<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$client = isset($argv[1]) ? $argv[1] : 'johnreyboaquina@gmail.com';

echo "Processing pending emails...\n";
processPendingEmails();

echo "\nLatest email_log entries for $client:\n";
$stmt = $conn->prepare("SELECT * FROM email_log WHERE to_email = ? ORDER BY timestamp DESC LIMIT 10");
$stmt->bind_param('s', $client);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    echo "[".$row['timestamp']."] to=".$row['to_email']." status=".$row['status']." method=".$row['method']."\n";
}

echo "\nLatest email_queue entries for $client:\n";
$stmt = $conn->prepare("SELECT * FROM email_queue WHERE to_email = ? ORDER BY created_at DESC LIMIT 10");
$stmt->bind_param('s', $client);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    echo "[".$row['created_at']."] id=".$row['id']." status=".$row['status']." attempts=".$row['attempts']."\n";
}

$conn->close();
?>