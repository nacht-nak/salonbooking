<?php
// API: Get Available Time Slots
header('Content-Type: application/json');

require_once '../includes/config.php';
require_once '../includes/functions.php';

// Get post data
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($input['service_id']) || !isset($input['date'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required parameters']);
    exit;
}

$service_id = sanitizeInput($input['service_id']);
$date = sanitizeInput($input['date']);

// Validate date format
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid date format']);
    exit;
}

// Get available slots
$slots = getAvailableSlots($service_id, $date);

echo json_encode(['slots' => $slots]);
?>
