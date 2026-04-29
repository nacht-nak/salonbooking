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
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    return $conn->real_escape_string(htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8'));
}

// Function to get a setting from the database
function getSetting($key, $default = '') {
    global $conn;
    $key = $conn->real_escape_string($key);
    $sql = "SELECT setting_value FROM settings WHERE setting_key = '$key'";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        return $row['setting_value'];
    }
    return $default;
}

// Function to update or insert a setting
function updateSetting($key, $value) {
    global $conn;
    $key = $conn->real_escape_string($key);
    $value = $conn->real_escape_string($value);
    
    $sql = "INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value') 
            ON DUPLICATE KEY UPDATE setting_value = '$value'";
    return $conn->query($sql);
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

// Function to get all products
function getAllProducts() {
    global $conn;
    $sql = "SELECT * FROM inventory WHERE stock > 0 ORDER BY created_at DESC";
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

// Function to get available time slots (returns all slots with status)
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
    $start_time = new DateTime($date . ' 09:00');
    $end_time = new DateTime($date . ' 18:00');
    $interval = new DateInterval('PT' . $duration . 'M');
    
    // Get currently booked times for this service (excluding cancelled ones)
    $sql = "SELECT DISTINCT booking_date FROM bookings 
            WHERE service_id = $service_id 
            AND DATE(booking_date) = '$date' 
            AND status != 'cancelled'";
    $result = $conn->query($sql);
    $booked_times = array();
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $booked_times[] = date('Y-m-d H:i', strtotime($row['booking_date']));
        }
    }
    
    $now = new DateTime();
    
    while ($start_time < $end_time) {
        $time_str = $start_time->format('H:i');
        $datetime_match = $start_time->format('Y-m-d H:i');
        
        $is_booked = in_array($datetime_match, $booked_times);
        $is_past = $start_time < $now;
        
        $slots[] = array(
            'time' => $time_str,
            'available' => (!$is_booked && !$is_past)
        );
        
        $start_time->add($interval);
    }
    
    return $slots;
}

// Function to create a booking
function createBooking($data) {
    global $conn;
    
    // Auto-fix: Check if reference_image column exists (needed for recently added feature)
    $check_col = $conn->query("SHOW COLUMNS FROM bookings LIKE 'reference_image'");
    if ($check_col && $check_col->num_rows == 0) {
        $conn->query("ALTER TABLE bookings ADD COLUMN reference_image VARCHAR(255) DEFAULT NULL AFTER notes");
    }
    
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
    
    // Handle file upload if present
    $reference_image = null;
    if (isset($data['reference_image']) && !empty($data['reference_image']['name'])) {
        $file = $data['reference_image'];
        $upload_dir = __DIR__ . '/../uploads/bookings/';
        
        // Create directory if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'ref_' . time() . '_' . rand(1000, 9999) . '.' . $extension;
        $target_file = $upload_dir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            $reference_image = $filename;
        }
    }
    
    // Insert booking
    $full_datetime = $booking_date . ' ' . $booking_time;
    $ref_img_val = $reference_image ? "'$reference_image'" : "NULL";
    $notes = sanitizeInput($data['notes']);
    $notes_val = !empty($notes) ? "'$notes'" : "NULL";
    
    $sql = "INSERT INTO bookings (client_name, client_email, client_phone, service_id, booking_date, status, notes, reference_image, created_at) 
            VALUES ('$client_name', '$client_email', '$client_phone', $service_id, '$full_datetime', 'confirmed', $notes_val, $ref_img_val, NOW())";
    
    if ($conn->query($sql)) {
        $booking_id = $conn->insert_id;
        
        // Send confirmation to client
        $email_subject = 'Registration Confirmation - ' . SALON_NAME;
        $has_image = ($reference_image !== null);
        $email_body = getBookingConfirmationEmail($booking_id, $client_name, $service['name'], $booking_date, $booking_time, $service['price'], $has_image);
        queueEmail($client_email, $email_subject, $email_body, 'high');
        
        // Send notification to salon
        $salon_body = getSalonNotificationEmail($client_name, $client_email, $client_phone, $service['name'], $booking_date, $booking_time);
        queueEmail(SALON_EMAIL, 'New Registration - ' . $client_name, $salon_body, 'high');
        
        return array(
            'success' => true, 
            'message' => 'Registration confirmed! Check your email for details.', 
            'booking_id' => $booking_id,
            'has_image' => ($reference_image !== null)
        );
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
function updateBookingStatus($booking_id, $status, $notes = null) {
    global $conn;
    
    $booking_id = sanitizeInput($booking_id);
    $status = sanitizeInput($status);
    
    $valid_statuses = array('confirmed', 'completed', 'cancelled');
    if (!in_array($status, $valid_statuses)) {
        return false;
    }
    
    $notes_update = "";
    if ($notes !== null) {
        $notes = sanitizeInput($notes);
        $notes_update = ", notes = '$notes'";
    }
    
    $sql = "UPDATE bookings SET status = '$status' $notes_update, updated_at = NOW() WHERE booking_id = $booking_id";
    
    if ($conn->query($sql)) {
        // Send notification email via queue (high priority)
        $booking = getBookingById($booking_id);
        if ($booking) {
            $subject = 'Registration Status Update - ' . SALON_NAME;
            $body = getStatusUpdateEmail($booking, $status);
            queueEmail($booking['client_email'], $subject, $body, 'high');
        }
        return true;
    }
    
    return false;
}

// Function to delete a booking
function deleteBooking($booking_id) {
    global $conn;
    $booking_id = (int)$booking_id;
    $sql = "DELETE FROM bookings WHERE booking_id = $booking_id";
    return $conn->query($sql);
}

// Email template functions
function getBookingConfirmationEmail($booking_id, $name, $service, $date, $time, $price, $has_image = false) {
    $salon_name = SALON_NAME;
    $salon_phone = SALON_PHONE;
    $salon_email = SALON_EMAIL;
    $primary_color = '#81c408';
    
    $attachment_note = '';
    if ($has_image) {
        $attachment_note = "
        <div style='margin-top: 20px; padding: 15px; background: #f0f7e4; border-left: 4px solid {$primary_color}; border-radius: 4px; font-size: 14px; color: #4e7a04;'>
            <strong>📌 Design Attachment:</strong> We have received your photo attachment. Our stylist will review your design request before your appointment.
        </div>";
    }
    
    return "<html><body style='font-family: \"Open Sans\", sans-serif; background-color: #f8f9fa; padding: 20px;'>
        <div style='max-width: 600px; margin: 0 auto; background-color: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee;'>
            <div style='background-color: {$primary_color}; padding: 30px; text-align: center; color: white;'>
                <h1 style='margin: 0; font-family: \"Raleway\", sans-serif; font-size: 24px; font-weight: 800; letter-spacing: 1px;'>{$salon_name}</h1>
                <p style='margin: 10px 0 0 0; opacity: 0.9;'>Registration Confirmation</p>
            </div>
            <div style='padding: 40px;'>
                <h2 style='color: #2c3e50; font-size: 20px; margin-bottom: 20px;'>Hello {$name},</h2>
                <p style='color: #5d6d7e; line-height: 1.6;'>Your appointment has been successfully registered. We look forward to providing you with a premium beauty experience.</p>
                
                {$attachment_note}

                <div style='background-color: #fcfdf9; border: 1px dashed {$primary_color}; padding: 25px; border-radius: 8px; margin: 30px 0;'>
                    <h3 style='color: #2c3e50; margin: 0 0 15px 0; font-size: 16px; border-bottom: 2px solid {$primary_color}; display: inline-block; padding-bottom: 5px;'>Appointment Summary</h3>
                    <table style='width: 100%; color: #5d6d7e; font-size: 15px;'>
                        <tr><td style='padding: 8px 0;'><strong>Reference ID:</strong></td><td style='padding: 8px 0; color: {$primary_color}; font-weight: bold;'>#{$booking_id}</td></tr>
                        <tr><td style='padding: 8px 0;'><strong>Service:</strong></td><td style='padding: 8px 0;'>{$service}</td></tr>
                        <tr><td style='padding: 8px 0;'><strong>Date:</strong></td><td style='padding: 8px 0;'>{$date}</td></tr>
                        <tr><td style='padding: 8px 0;'><strong>Time:</strong></td><td style='padding: 8px 0;'>{$time}</td></tr>
                        <tr><td style='padding: 8px 0;'><strong>Price:</strong></td><td style='padding: 8px 0; font-weight: bold; color: #333;'>₱" . number_format($price, 2) . "</td></tr>
                    </table>
                </div>

                <div style='background-color: #f8f9fa; padding: 20px; border-radius: 8px;'>
                    <p style='margin: 0 0 10px 0; font-weight: bold; color: #2c3e50;'>Salon Details:</p>
                    <p style='margin: 5px 0; color: #5d6d7e; font-size: 14px;'>📍 " . SALON_ADDRESS . "</p>
                    <p style='margin: 5px 0; color: #5d6d7e; font-size: 14px;'>📞 " . $salon_phone . "</p>
                    <p style='margin: 5px 0; color: #5d6d7e; font-size: 14px;'>📧 " . $salon_email . "</p>
                </div>

                <p style='color: #95a5a6; font-size: 13px; margin-top: 30px; text-align: center; font-style: italic;'>Please arrive 10 minutes early. For cancellations, please call us 24 hours in advance.</p>
            </div>
            <div style='background-color: #f8f9fa; padding: 20px; text-align: center; border-top: 1px solid #eee;'>
                <p style='margin: 0; color: #bdc3c7; font-size: 12px;'>&copy; " . date('Y') . " {$salon_name}. All rights reserved.</p>
            </div>
        </div>
    </body></html>";
}

function getSalonNotificationEmail($name, $email, $phone, $service, $date, $time) {
    $primary_color = '#81c408';
    return "<html><body style='font-family: sans-serif; background-color: #f4f4f4; padding: 20px;'>
        <div style='background-color: white; padding: 25px; border-radius: 8px; border-top: 4px solid {$primary_color};'>
            <h2 style='color: #333; margin-top: 0;'>New Registration Alert</h2>
            <div style='background-color: #f9f9f9; padding: 20px; border-radius: 4px;'>
                <p style='margin: 10px 0;'><strong>Client:</strong> {$name}</p>
                <p style='margin: 10px 0;'><strong>Email:</strong> <a href='mailto:{$email}'>{$email}</a></p>
                <p style='margin: 10px 0;'><strong>Phone:</strong> <a href='tel:{$phone}'>{$phone}</a></p>
                <p style='margin: 10px 0; color: {$primary_color};'><strong>Service:</strong> {$service}</p>
                <p style='margin: 10px 0;'><strong>Date:</strong> {$date}</p>
                <p style='margin: 10px 0;'><strong>Time:</strong> {$time}</p>
            </div>
            <p style='margin-top: 20px; text-align: center;'><a href='" . (isset($_SERVER['HTTP_HOST']) ? "http://{$_SERVER['HTTP_HOST']}/salon_booking/admin/bookings.php" : "#") . "' style='background-color: {$primary_color}; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View in Admin Panel</a></p>
        </div>
    </body></html>";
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
    
    $notes_html = '';
    if (!empty($booking['notes'])) {
        $notes_html = "
            <div style='margin: 20px 0; padding: 15px; background: #fff8e1; border-left: 4px solid #ffc107; font-size: 14px; color: #5d4037;'>
                <strong>Admin Note / Special Instructions:</strong><br>
                " . nl2br(htmlspecialchars($booking['notes'])) . "
            </div>";
    }

    return "<html><body style='font-family: sans-serif; padding: 20px;'>
        <div style='max-width: 600px; margin: 0 auto; border: 1px solid #ddd; padding: 30px; border-radius: 8px;'>
            <h2 style='color: #81c408;'>Registration Status Update</h2>
            <p>Dear {$booking['client_name']},</p>
            <p style='font-size: 16px; color: #333; background: #f9f9f9; padding: 15px; border-left: 4px solid #81c408;'>{$status_message}</p>
            
            {$notes_html}

            <p><strong>Service:</strong> {$booking['service_name']}</p>
            <p><strong>Reference ID:</strong> #{$booking['booking_id']}</p>
            <p style='margin-top: 25px; color: #999; font-size: 12px;'>Thank you for choosing " . SALON_NAME . "</p>
        </div>
    </body></html>";
}
?>
