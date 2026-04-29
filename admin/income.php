<?php
// Admin Income Summary
require_once '../includes/config.php';
require_once '../includes/functions.php';

checkAdminLogin();

// ── Calculate income from bookings ──────────────────────────────────────────
$booking_income = $conn->query("SELECT SUM(s.price) as total FROM bookings b JOIN services s ON b.service_id = s.service_id WHERE b.status = 'completed'")->fetch_assoc()['total'] ?? 0;

// ── Calculate income from sales ─────────────────────────────────────────────
$sales_income = $conn->query("SELECT SUM(total_price) as total FROM sales")->fetch_assoc()['total'] ?? 0;

$total_income = $booking_income + $sales_income;

// ── Get recent records for summary ──────────────────────────────────────────
$recent_bookings = $conn->query("SELECT b.booking_id, b.client_name, s.name as service_name, s.price, b.booking_date FROM bookings b JOIN services s ON b.service_id = s.service_id WHERE b.status = 'completed' ORDER BY b.booking_date DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

$recent_sales = $conn->query("SELECT s.id, i.name as product_name, s.total_price, s.sale_date FROM sales s JOIN inventory i ON s.product_id = i.id ORDER BY s.sale_date DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// Monthly data for chart (Bookings + Sales combined)
$monthly_income_data = $conn->query("
    SELECT month, SUM(income) as total_income FROM (
        SELECT DATE_FORMAT(booking_date, '%Y-%m') as month, SUM(s.price) as income FROM bookings b JOIN services s ON b.service_id = s.service_id WHERE b.status = 'completed' GROUP BY month
        UNION ALL
        SELECT DATE_FORMAT(sale_date, '%Y-%m') as month, SUM(total_price) as income FROM sales GROUP BY month
    ) as combined_income GROUP BY month ORDER BY month DESC LIMIT 12
")->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Income Summary - ABING'S E-BOOKING SALON</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .income-card {
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
            text-align: center;
        }
        .income-card h3 { margin-top: 0; color: #666; font-size: 14px; }
        .income-card .number { font-size: 28px; font-weight: bold; color: #667eea; margin: 10px 0; }
        .income-card .total-label { color: #888; font-size: 13px; }
        .summary-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .summary-table th, .summary-table td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; }
        .summary-table th { color: #888; font-weight: 600; font-size: 12px; text-transform: uppercase; }
        .summary-table td { font-size: 14px; }
        .badge { padding: 4px 8px; border-radius: 40px; font-size: 11px; font-weight: 600; }
        .badge-booking { background: #e3f2fd; color: #1976d2; }
        .badge-sale { background: #f3e5f5; color: #7b1fa2; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <div class="top-navbar">
                <h1>Income Summary</h1>
                <div class="user-menu">
                    <div class="user-name">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>

            <div class="content">
                <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 30px;">
                    <div class="income-card">
                        <h3>Booking Income</h3>
                        <div class="number">₱<?php echo number_format($booking_income, 2); ?></div>
                        <div class="total-label">Completed appointments</div>
                    </div>
                    <div class="income-card">
                        <h3>Sales Income</h3>
                        <div class="number">₱<?php echo number_format($sales_income, 2); ?></div>
                        <div class="total-label">Inventory products</div>
                    </div>
                    <div class="income-card" style="border: 2px solid #667eea;">
                        <h3>Total Income</h3>
                        <div class="number" style="font-size: 32px;">₱<?php echo number_format($total_income, 2); ?></div>
                        <div class="total-label">Combined revenue</div>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div class="card">
                        <h3>Monthly Revenue Trend</h3>
                        <canvas id="incomeChart"></canvas>
                    </div>

                    <div class="card">
                        <h3>Recent Transactions</h3>
                        <table class="summary-table">
                            <thead>
                                <tr>
                                    <th>Ref / Item</th>
                                    <th>Source</th>
                                    <th>Income</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_bookings as $b): ?>
                                <tr>
                                    <td>#<?php echo $b['booking_id']; ?> - <?php echo htmlspecialchars($b['service_name']); ?></td>
                                    <td><span class="badge badge-booking">Booking</span></td>
                                    <td>₱<?php echo number_format($b['price'], 2); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($b['booking_date'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php foreach ($recent_sales as $s): ?>
                                <tr>
                                    <td>#<?php echo $s['id']; ?> - <?php echo htmlspecialchars($s['product_name']); ?></td>
                                    <td><span class="badge badge-sale">Product Sale</span></td>
                                    <td>₱<?php echo number_format($s['total_price'], 2); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($s['sale_date'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('incomeChart').getContext('2d');
        const monthlyData = <?php echo json_encode(array_reverse($monthly_income_data)); ?>;
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: monthlyData.map(d => d.month),
                datasets: [{
                    label: 'Total Revenue (₱)',
                    data: monthlyData.map(d => d.total_income),
                    backgroundColor: 'rgba(102, 126, 234, 0.6)',
                    borderColor: '#667eea',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>
