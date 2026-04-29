<?php
// Admin Dashboard
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check if admin is logged in
checkAdminLogin();

// Get dashboard statistics
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$today_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE DATE(booking_date) = CURDATE()")->fetch_assoc()['count'];
$pending_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed'")->fetch_assoc()['count'];
$total_services = $conn->query("SELECT COUNT(*) as count FROM services")->fetch_assoc()['count'];

// Get inventory stats
$total_products = $conn->query("SELECT COUNT(*) as count FROM inventory")->fetch_assoc()['count'];
$low_stock_products = $conn->query("SELECT COUNT(*) as count FROM inventory WHERE stock < 5 AND stock > 0")->fetch_assoc()['count'];
$out_of_stock_products = $conn->query("SELECT COUNT(*) as count FROM inventory WHERE stock = 0")->fetch_assoc()['count'];

// Get income stats
$booking_income = $conn->query("SELECT SUM(s.price) as total FROM bookings b JOIN services s ON b.service_id = s.service_id WHERE b.status = 'completed'")->fetch_assoc()['total'] ?? 0;
$sales_income = $conn->query("SELECT SUM(total_price) as total FROM sales")->fetch_assoc()['total'] ?? 0;
$total_income = $booking_income + $sales_income;


// Get recent bookings
$recent_bookings = getAllBookings();
$recent_bookings = array_slice($recent_bookings, 0, 10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABING'S E-BOOKING SALON</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar h2 {
            margin: 0 0 30px 0;
            font-size: 22px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 15px;
        }
        
        .sidebar ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .sidebar li {
            margin-bottom: 10px;
        }
        
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .main-content {
            margin-left: 250px;
            flex: 1;
            background: #f5f5f5;
        }
        
        .top-navbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .top-navbar h1 {
            margin: 0;
            color: #333;
            font-size: 24px;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-name {
            color: #666;
            font-size: 14px;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        
        .logout-btn:hover {
            background: #c0392b;
        }
        
        .content {
            padding: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            margin: 0 0 10px 0;
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
        }
        
        .section-title {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .section-title a {
            font-size: 14px;
            background: #667eea;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
        }
        
        .bookings-table {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .bookings-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .bookings-table th {
            background: #f5f5f5;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #ddd;
        }
        
        .bookings-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-confirmed {
            background: #e8f8f5;
            color: #27ae60;
        }
        
        .status-completed {
            background: #e8f5f9;
            color: #2980b9;
        }
        
        .status-cancelled {
            background: #fee;
            color: #c33;
        }
        
        .action-btn {
            padding: 6px 12px;
            margin-right: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-edit {
            background: #3498db;
            color: white;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                margin-bottom: 20px;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .top-navbar {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <h1>Dashboard</h1>
                <div class="user-menu">
                    <div class="user-name">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
            
            <!-- Content Area -->
            <div class="content">
                <!-- Statistics -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Today's Bookings</h3>
                        <div class="number"><?php echo $today_bookings; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Income</h3>
                        <div class="number">₱<?php echo number_format($total_income, 2); ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Out of Stock</h3>
                        <div class="number" style="color: <?php echo $out_of_stock_products > 0 ? '#e74c3c' : '#667eea'; ?>"><?php echo $out_of_stock_products; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Low Stock</h3>
                        <div class="number" style="color: <?php echo $low_stock_products > 0 ? '#f39c12' : '#667eea'; ?>"><?php echo $low_stock_products; ?></div>
                    </div>
                </div>
                
                <!-- Recent Bookings -->
                <div>
                    <div class="section-title">
                        <span>Recent Bookings</span>
                        <a href="bookings.php">View All</a>
                    </div>
                    
                    <div class="bookings-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Client Name</th>
                                    <th>Service</th>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_bookings as $booking): ?>
                                    <tr>
                                        <td>#<?php echo $booking['booking_id']; ?></td>
                                        <td><?php echo htmlspecialchars($booking['client_name']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['service_name']); ?></td>
                                        <td><?php echo date('M d, Y H:i', strtotime($booking['booking_date'])); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                                                <?php echo ucfirst($booking['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="edit-booking.php?id=<?php echo $booking['booking_id']; ?>" class="action-btn btn-edit">Edit</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
