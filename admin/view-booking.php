<?php
// View Booking Details
require_once '../includes/config.php';
require_once '../includes/functions.php';

checkAdminLogin();

// Get booking ID from URL
if (!isset($_GET['id'])) {
    redirect('bookings.php');
}

$booking_id = sanitizeInput($_GET['id']);
$booking = getBookingById($booking_id);

if (!$booking) {
    redirect('bookings.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Booking - ABING'S E-BOOKING SALON</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <h1>Booking Details</h1>
                <div class="user-menu">
                    <div class="user-name">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
            
            <!-- Content Area -->
            <div class="content">
                <div class="card">
                    <div class="card-title">Booking #<?php echo $booking['booking_id']; ?></div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                        <div>
                            <h3>Client Information</h3>
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($booking['client_name']); ?></p>
                            <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($booking['client_email']); ?>"><?php echo htmlspecialchars($booking['client_email']); ?></a></p>
                            <p><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars($booking['client_phone']); ?>"><?php echo htmlspecialchars($booking['client_phone']); ?></a></p>
                            <?php if (!empty($booking['notes'])): ?>
                                <p><strong>Notes:</strong></p>
                                <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; border-left: 4px solid #007bff; font-style: italic;">
                                    <?php echo nl2br(htmlspecialchars($booking['notes'])); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div>
                            <h3>Service & Timing</h3>
                            <p><strong>Service:</strong> <?php echo htmlspecialchars($booking['service_name']); ?></p>
                            <p><strong>Duration:</strong> <?php echo $booking['duration']; ?> minutes</p>
                            <p><strong>Date & Time:</strong> <?php echo date('F d, Y - H:i A', strtotime($booking['booking_date'])); ?></p>
                            <p><strong>Price:</strong> ₱<?php echo number_format($booking['price'], 2); ?></p>
                        </div>
                    </div>
                    
                    <?php if (!empty($booking['reference_image'])): ?>
                    <div style="margin-top: 20px;">
                        <h3>Reference Image</h3>
                        <div style="max-width: 400px; border: 1px solid #ddd; padding: 10px; border-radius: 8px; background: #fff;">
                            <img src="../uploads/bookings/<?php echo htmlspecialchars($booking['reference_image']); ?>" 
                                 alt="Reference" 
                                 style="width: 100%; border-radius: 4px; cursor: pointer;"
                                 onclick="window.open(this.src)">
                            <p style="font-size: 12px; color: #666; margin-top: 5px; text-align: center;">Click to enlarge</p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div style="margin-top: 20px;">
                        <h3>Booking Status</h3>
                        <p>
                            <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </p>
                        
                        <form method="POST" action="bookings.php" style="display: inline;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                            
                            <label for="status" style="display: inline-block; margin-right: 10px;">Update Status:</label>
                            <select id="status" name="status" style="padding: 8px; margin-right: 10px;">
                                <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                            
                            <div style="margin: 15px 0;">
                                <label for="notes" style="display: block; margin-bottom: 5px; font-weight: 600;">Status Note / Special Instructions:</label>
                                <textarea name="notes" id="notes" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"><?php echo htmlspecialchars($booking['notes']); ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn-submit" style="display: inline-block;">Update Status & Note</button>
                        </form>
                    </div>
                </div>
                
                <div style="margin-top: 20px;">
                    <a href="bookings.php" class="btn btn-primary">← Back to Bookings</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
