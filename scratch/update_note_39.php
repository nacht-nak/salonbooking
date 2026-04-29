<?php
require_once 'includes/config.php';
$id = 39;
$note = 'confirmed the user';
$sql = "UPDATE bookings SET notes = '$note' WHERE booking_id = $id";
if ($conn->query($sql)) {
    echo "Note for Booking ID 39 has been updated to: '$note'";
} else {
    echo "Error updating note: " . $conn->error;
}
?>
