<?php
require_once 'includes/config.php';

$sql = "ALTER TABLE bookings ADD COLUMN reference_image VARCHAR(255) DEFAULT NULL AFTER notes";
if ($conn->query($sql)) {
    echo "Column 'reference_image' added successfully.";
} else {
    echo "Error adding column: " . $conn->error;
}
?>
