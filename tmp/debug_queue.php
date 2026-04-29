<?php
require_once 'includes/config.php';
$res = $conn->query("SELECT status, COUNT(*) as count, GROUP_CONCAT(DISTINCT error_message SEPARATOR ' | ') as errors FROM email_queue GROUP BY status");
while($row = $res->fetch_assoc()) {
    echo "Status: " . $row['status'] . " | Count: " . $row['count'] . " | Errors: " . $row['errors'] . "\n";
}
?>
