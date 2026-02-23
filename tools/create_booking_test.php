<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$data = [
    'name' => 'Test User',
    'email' => 'johnreyboaquina@gmail.com',
    'phone' => '+1234567890',
    'service_id' => 1,
    'booking_date' => date('Y-m-d', strtotime('+1 day')),
    'booking_time' => '10:00'
];

$result = createBooking($data);
print_r($result);

echo "\nProcessing pending emails...\n";
processPendingEmails();

echo "\nLatest email_log entries for " . $data['email'] . ":\n";
$stmt = $conn->prepare("SELECT * FROM email_log WHERE to_email = ? ORDER BY timestamp DESC LIMIT 5");
$stmt->bind_param('s', $data['email']);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    echo "[".$row['timestamp']."] to=".$row['to_email']." status=".$row['status']." method=".$row['method']."\n";
}

$conn->close();
?>