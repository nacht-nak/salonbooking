<?php
require_once 'includes/config.php';
$id = 39;
$result = $conn->query("SELECT notes FROM bookings WHERE booking_id = $id");
if ($result && $row = $result->fetch_assoc()) {
    echo "NOTE_START:" . $row['notes'] . ":NOTE_END";
} else {
    echo "Booking ID 39 not found or no notes.";
}
?>
