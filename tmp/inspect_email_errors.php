<?php
require_once 'includes/config.php';
$res = $conn->query("SELECT error_message, COUNT(*) as count FROM email_queue WHERE status = 'failed' GROUP BY error_message");
while($row = $res->fetch_assoc()) {
    echo "Error: " . $row['error_message'] . " | Count: " . $row['count'] . "\n";
}
echo "\nLast 5 logs:\n";
$res = $conn->query("SELECT * FROM email_log ORDER BY timestamp DESC LIMIT 5");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
?>
