<?php
require_once 'includes/config.php';
$res = $conn->query("SELECT DISTINCT category FROM services");
$cats = [];
while($row = $res->fetch_assoc()) {
    $cats[] = $row['category'];
}
echo "Existing Categories: " . implode(', ', $cats) . "\n\n";

$res = $conn->query("SELECT name FROM services");
$names = [];
while($row = $res->fetch_assoc()) {
    $names[] = $row['name'];
}
echo "Existing Services: " . implode(', ', $names) . "\n";
?>
