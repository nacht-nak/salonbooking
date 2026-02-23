<?php
// Admin Bookings Management
require_once '../includes/config.php';
require_once '../includes/functions.php';

checkAdminLogin();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] == 'update_status') {
        $booking_id = sanitizeInput($_POST['booking_id']);
        $status = sanitizeInput($_POST['status']);
        
        if (updateBookingStatus($booking_id, $status)) {
            $message = 'Booking status updated successfully!';
            $message_type = 'success';
        } else {
            $message = 'Error updating booking status';
            $message_type = 'error';
        }
    }

    // Handle delete
   // Handle delete
if ($_POST['action'] == 'delete_booking') {
    $booking_id = sanitizeInput($_POST['booking_id']);

    try {
        $pdo->beginTransaction();

        // Delete related records first (if you have foreign key references)
        // Uncomment the lines below if you have related tables:
        // $stmt = $pdo->prepare("DELETE FROM booking_services WHERE booking_id = ?");
        // $stmt->execute([$booking_id]);

        // $stmt = $pdo->prepare("DELETE FROM payments WHERE booking_id = ?");
        // $stmt->execute([$booking_id]);

        // Delete the main booking record
        $stmt = $pdo->prepare("DELETE FROM bookings WHERE booking_id = ?");
        $stmt->execute([$booking_id]);

        $pdo->commit();

        $message = 'Booking deleted successfully!';
        $message_type = 'success';

    } catch (PDOException $e) {
        $pdo->rollBack();
        $message = 'Error deleting booking: ' . $e->getMessage();
        $message_type = 'error';
    }
}
}

// Get filters from query parameters
$filters = array(
    'status' => $_GET['status'] ?? '',
    'date' => $_GET['date'] ?? ''
);

// Get all bookings with filters
$bookings = getAllBookings($filters);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABING'S E-BOOKING SALON</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>🏛 Salon Admin</h2>
            <ul>
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="bookings.php" class="active">📅 Bookings</a></li>
                <li><a href="services.php">✂️ Services</a></li>
                <li><a href="admins.php">👥 Staff Members</a></li>
                <li><a href="reports.php">📈 Reports</a></li>
                <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <h1>Bookings Management</h1>
                <div class="user-menu">
                    <div class="user-name">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
            
            <!-- Content Area -->
            <div class="content">
                <?php if (isset($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Filters -->
                <div class="filters-section">
                    <h3>Filter Bookings</h3>
                    <form method="GET" class="filter-form">
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select id="status" name="status" onchange="this.form.submit()">
                                <option value="">All Statuses</option>
                                <option value="confirmed" <?php echo $filters['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="completed" <?php echo $filters['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $filters['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="date">Date:</label>
                            <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($filters['date']); ?>" onchange="this.form.submit()">
                        </div>
                    </form>
                </div>
                
                <!-- Bookings Table -->
                <div class="bookings-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client Name</th>
                                <th>Email</th>
                                <th>Service</th>
                                <th>Date & Time</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($bookings) > 0): ?>
                                <?php foreach ($bookings as $booking): ?>
                                    <tr>
                                        <td>#<?php echo $booking['booking_id']; ?></td>
                                        <td><?php echo htmlspecialchars($booking['client_name']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['client_email']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['service_name']); ?></td>
                                        <td><?php echo date('M d, Y H:i', strtotime($booking['booking_date'])); ?></td>
                                        <td>$<?php echo number_format($booking['price'], 2); ?></td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                                                <select name="status" onchange="this.form.submit()" class="status-select">
                                                    <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                    <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                    <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td style="display: flex; gap: 6px; align-items: center;">
                                            <a href="view-booking.php?id=<?php echo $booking['booking_id']; ?>" class="action-btn btn-view">View</a>

                                            <!-- Delete Button -->
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete booking #<?php echo $booking['booking_id']; ?>? This cannot be undone.');">
                                                <input type="hidden" name="action" value="delete_booking">
                                                <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                                                <button type="submit" class="action-btn btn-delete" style="background-color: #e74c3c; color: white; border: none; cursor: pointer; padding: 5px 10px; border-radius: 4px;">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No bookings found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>