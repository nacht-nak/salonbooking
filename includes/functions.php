<?php
// Include configuration
require_once 'config.php';
require_once 'mail.php';

// Function to validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Function to sanitize input
function sanitizeInput($input) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8'));
}

// Function to redirect
function redirect($url) {
    header("Location: " . $url);
    exit;
}

// Function to generate response
function sendResponse($type, $message) {
    return json_encode(['status' => $type, 'message' => $message]);
}

// Function to send email using PHPMailer
function sendEmail($to, $subject, $body) {
    require_once 'mail.php';
    return sendEmailViaMailer($to, $subject, $body);
}

// Function to check if admin is logged in
function checkAdminLogin() {
    if (!isset($_SESSION['admin_id'])) {
        redirect('login.php');
    }
}

// Function to get all services
function getAllServices() {
    global $conn;
    $sql = "SELECT * FROM services WHERE is_active = 1 ORDER BY name";
    $result = $conn->query($sql);
    
    if (!$result) {
        return array();
    }
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Function to get service by ID
function getServiceById($id) {
    global $conn;
    $id = sanitizeInput($id);
    $sql = "SELECT * FROM services WHERE service_id = $id";
    $result = $conn->query($sql);
    
    return $result ? $result->fetch_assoc() : null;
}

// Function to get all bookings with filters
function getAllBookings($filters = array()) {
    global $conn;
    
    $sql = "SELECT b.*, s.name as service_name, s.duration, s.price 
            FROM bookings b 
            JOIN services s ON b.service_id = s.service_id 
            WHERE 1=1";
    
    if (isset($filters['status']) && $filters['status'] !== '') {
        $status = sanitizeInput($filters['status']);
        $sql .= " AND b.status = '$status'";
    }
    
    if (isset($filters['date']) && $filters['date'] !== '') {
        $date = sanitizeInput($filters['date']);
        $sql .= " AND DATE(b.booking_date) = '$date'";
    }
    
    $sql .= " ORDER BY b.booking_date DESC";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : array();
}

// Function to get available time slots
function getAvailableSlots($service_id, $date) {
    global $conn;
    
    $service_id = sanitizeInput($service_id);
    $date = sanitizeInput($date);
    
    $service = getServiceById($service_id);
    if (!$service) {
        return array();
    }
    
    $duration = $service['duration'];
    $slots = array();
    
    // Opening hours: 9 AM to 6 PM
    $start_time = new DateTime('09:00');
    $end_time = new DateTime('18:00');
    $interval = new DateInterval('PT' . $duration . 'M');
    
    $sql = "SELECT DISTINCT booking_date FROM bookings 
            WHERE service_id = $service_id AND DATE(booking_date) = '$date'";
    $result = $conn->query($sql);
    $booked_times = array();
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $booked_times[] = $row['booking_date'];
        }
    }
    
    while ($start_time < $end_time) {
        $time_str = $start_time->format('H:i');
        $datetime_str = $date . ' ' . $time_str;
        
        if (!in_array($datetime_str, $booked_times)) {
            $slots[] = $time_str;
        }
        
        $start_time->add($interval);
    }
    
    return $slots;
}

// Function to create a booking
function createBooking($data) {
    global $conn;
    
    $client_name = sanitizeInput($data['name']);
    $client_email = sanitizeInput($data['email']);
    $client_phone = sanitizeInput($data['phone']);
    $service_id = sanitizeInput($data['service_id']);
    $booking_date = sanitizeInput($data['booking_date']);
    $booking_time = sanitizeInput($data['booking_time']);
    
    // Validate data
    if (empty($client_name) || empty($client_email) || empty($client_phone) || empty($service_id) || empty($booking_date) || empty($booking_time)) {
        return array('success' => false, 'message' => 'All fields are required');
    }
    
    if (!isValidEmail($client_email)) {
        return array('success' => false, 'message' => 'Invalid email address');
    }
    
    // Check if datetime is not in the past
    $datetime = new DateTime($booking_date . ' ' . $booking_time);
    if ($datetime <= new DateTime()) {
        return array('success' => false, 'message' => 'Booking date and time must be in the future');
    }
    
    // Check if slot is already booked
    $check_sql = "SELECT * FROM bookings WHERE service_id = $service_id AND booking_date = '$booking_date $booking_time' AND status != 'cancelled'";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows > 0) {
        return array('success' => false, 'message' => 'This time slot is already booked');
    }
    
    // Get service details
    $service = getServiceById($service_id);
    if (!$service) {
        return array('success' => false, 'message' => 'Invalid service selected');
    }
    
    // Insert booking
    $full_datetime = $booking_date . ' ' . $booking_time;
    $sql = "INSERT INTO bookings (client_name, client_email, client_phone, service_id, booking_date, status, created_at) 
            VALUES ('$client_name', '$client_email', '$client_phone', $service_id, '$full_datetime', 'confirmed', NOW())";
    
    if ($conn->query($sql)) {
        $booking_id = $conn->insert_id;
        
        // Send confirmation email via queue (real-time)
        $email_subject = 'Booking Confirmation - ' . SALON_NAME;
        $email_body = getBookingConfirmationEmail($booking_id, $client_name, $service['name'], $booking_date, $booking_time, $service['price']);
        
        queueEmail($client_email, $email_subject, $email_body, 'high');
        
        // Send notification to salon (high priority)
        $salon_body = getSalonNotificationEmail($client_name, $client_email, $client_phone, $service['name'], $booking_date, $booking_time);
        queueEmail(SALON_EMAIL, 'New Booking - ' . $client_name, $salon_body, 'high');
        
        // Process pending emails immediately
        processPendingEmails();
        
        return array('success' => true, 'message' => 'Booking confirmed! Check your email for details.', 'booking_id' => $booking_id);
    } else {
        return array('success' => false, 'message' => 'Error creating booking: ' . $conn->error);
    }
}

// Function to get booking details
function getBookingById($id) {
    global $conn;
    $id = sanitizeInput($id);
    $sql = "SELECT b.*, s.name as service_name, s.price, s.duration 
            FROM bookings b 
            JOIN services s ON b.service_id = s.service_id 
            WHERE b.booking_id = $id";
    $result = $conn->query($sql);
    
    return $result ? $result->fetch_assoc() : null;
}

// Function to update booking status
function updateBookingStatus($booking_id, $status) {
    global $conn;
    
    $booking_id = sanitizeInput($booking_id);
    $status = sanitizeInput($status);
    
    $valid_statuses = array('confirmed', 'completed', 'cancelled');
    if (!in_array($status, $valid_statuses)) {
        return false;
    }
    
    $sql = "UPDATE bookings SET status = '$status', updated_at = NOW() WHERE booking_id = $booking_id";
    
    if ($conn->query($sql)) {
        // Send notification email via queue (high priority)
        $booking = getBookingById($booking_id);
        if ($booking) {
            $subject = 'Booking Status Update - ' . SALON_NAME;
            $body = getStatusUpdateEmail($booking, $status);
            queueEmail($booking['client_email'], $subject, $body, 'high');
            // Process immediately
            processPendingEmails();
        }
        return true;
    }
    
    return false;
}

// Email template functions
function getBookingConfirmationEmail($booking_id, $name, $service, $date, $time, $price) {
    $clinic_name = SALON_NAME;
    $clinic_phone = SALON_PHONE;
    $clinic_email = SALON_EMAIL;
    
    return "
    <html>
    <body style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;'>
        <div style='background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);'>
            <h2 style='color: #333; text-align: center;'>Booking Confirmation</h2>
            <p style='color: #666; font-size: 14px;'>Dear $name,</p>
            
            <p style='color: #666; font-size: 14px;'>Thank you for booking with us! Your appointment has been confirmed.</p>
            
            <div style='background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;'>
                <h3 style='color: #333; margin: 0 0 10px 0;'>Booking Details</h3>
                <p style='margin: 5px 0;'><strong>Booking ID:</strong> #{$booking_id}</p>
                <p style='margin: 5px 0;'><strong>Service:</strong> {$service}</p>
                <p style='margin: 5px 0;'><strong>Date:</strong> {$date}</p>
                <p style='margin: 5px 0;'><strong>Time:</strong> {$time}</p>
                <p style='margin: 5px 0;'><strong>Price:</strong> \${$price}</p>
            </div>
            
            <div style='background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;'>
                <h4 style='color: #333; margin: 0 0 10px 0;'>Salon Information</h4>
                <p style='margin: 5px 0;'><strong>{$clinic_name}</strong></p>
                <p style='margin: 5px 0;'>📞 {$clinic_phone}</p>
                <p style='margin: 5px 0;'>📧 {$clinic_email}</p>
            </div>
            
            <p style='color: #999; font-size: 12px; margin-top: 20px;'>
                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.
            </p>
        </div>
    </body>
    </html>
    ";
}

function getSalonNotificationEmail($name, $email, $phone, $service, $date, $time) {
    return "
    <html>
    <body style='font-family: Arial, sans-serif;'>
        <div style='background-color: white; padding: 20px; border-radius: 8px;'>
            <h2 style='color: #333;'>New Booking Received</h2>
            
            <div style='background-color: #f9f9f9; padding: 15px; border-radius: 4px;'>
                <p><strong>Client Name:</strong> {$name}</p>
                <p><strong>Email:</strong> {$email}</p>
                <p><strong>Phone:</strong> {$phone}</p>
                <p><strong>Service:</strong> {$service}</p>
                <p><strong>Date:</strong> {$date}</p>
                <p><strong>Time:</strong> {$time}</p>
            </div>
        </div>
    </body>
    </html>
    ";
}

function getStatusUpdateEmail($booking, $status) {
    $status_message = '';
    switch ($status) {
        case 'completed':
            $status_message = 'Your appointment has been completed. Thank you for visiting us!';
            break;
        case 'cancelled':
            $status_message = 'Your appointment has been cancelled.';
            break;
        case 'confirmed':
            $status_message = 'Your appointment is confirmed.';
            break;
    }
    
    return "
    <html>
    <body style='font-family: Arial, sans-serif;'>
        <div style='padding: 20px;'>
            <h2 style='color: #333;'>Booking Status Update</h2>
            <p>Dear {$booking['client_name']},</p>
            <p>{$status_message}</p>
            <p><strong>Service:</strong> {$booking['service_name']}</p>
            <p><strong>Booking ID:</strong> #{$booking['booking_id']}</p>
        </div>
    </body>
    </html>
    ";
}
?>
