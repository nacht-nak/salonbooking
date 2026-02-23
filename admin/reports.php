<?php
// Reports & Analytics
require_once '../includes/config.php';
require_once '../includes/functions.php';

checkAdminLogin();

// Get statistics
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$completed_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'completed'")->fetch_assoc()['count'];
$cancelled_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'cancelled'")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(s.price) as total FROM bookings b JOIN services s ON b.service_id = s.service_id WHERE b.status = 'completed'")->fetch_assoc()['total'] ?? 0;

// Get monthly data for chart
$monthly_data = $conn->query("SELECT DATE_FORMAT(booking_date, '%Y-%m') as month, COUNT(*) as count FROM bookings GROUP BY DATE_FORMAT(booking_date, '%Y-%m') ORDER BY month DESC LIMIT 12");

// Get service popularity
$service_stats = $conn->query("SELECT s.name, COUNT(b.booking_id) as bookings, SUM(s.price) as revenue FROM bookings b JOIN services s ON b.service_id = s.service_id WHERE b.status != 'cancelled' GROUP BY s.name ORDER BY bookings DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - ABING'S E-BOOKING SALON</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .section-header .card-title {
            margin-bottom: 0;
        }
        .print-btn {
            background-color: #667eea;
            color: white;
            border: none;
            padding: 7px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s;
        }
        .print-btn:hover {
            background-color: #5563c1;
        }
        .stats-section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .stats-section-title h2 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        /* Print Styles */
        @media print {
            body * { visibility: hidden; }
            .print-area, .print-area * { visibility: visible; }
            .print-area {
                position: fixed;
                left: 0;
                top: 0;
                width: 100%;
                padding: 20px;
            }
            .print-btn { display: none !important; }
            .section-header .print-btn { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>🏛 Salon Admin</h2>
            <ul>
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="bookings.php">📅 Bookings</a></li>
                <li><a href="services.php">✂️ Services</a></li>
                <li><a href="admins.php">👥 Staff Members</a></li>
                <li><a href="reports.php" class="active">📈 Reports</a></li>
                <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <h1>Reports & Analytics</h1>
                <div class="user-menu">
                    <div class="user-name">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
            
            <!-- Content Area -->
            <div class="content">

                <!-- ── SECTION 1: Statistics Cards ── -->
                <div class="stats-section-title">
                    <h2>📊 Overview Statistics</h2>
                    <button class="print-btn" onclick="printSection('section-stats')">🖨️ Print Statistics</button>
                </div>
                <div id="section-stats" class="stats-grid">
                    <div class="stat-card">
                        <h3>Total Bookings</h3>
                        <div class="number"><?php echo $total_bookings; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Completed Bookings</h3>
                        <div class="number"><?php echo $completed_bookings; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Cancelled Bookings</h3>
                        <div class="number"><?php echo $cancelled_bookings; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Revenue</h3>
                        <div class="number" style="font-size: 28px;">₱<?php echo number_format($total_revenue, 2); ?></div>
                    </div>
                </div>
                
                <!-- ── SECTION 2 & 3: Charts ── -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px;">

                    <!-- Monthly Bookings Chart -->
                    <div class="card">
                        <div class="section-header">
                            <div class="card-title">Monthly Bookings</div>
                           
                        </div>
                        <div id="section-monthly">
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- Service Popularity Chart -->
                    <div class="card">
                        <div class="section-header">
                            <div class="card-title">Top Services by Bookings</div>
                            
                            <canvas id="serviceChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- ── SECTION 4: Service Performance Table ── -->
                <div class="card" style="margin-top: 30px;">
                    <div class="section-header">
                        <div class="card-title">Service Performance</div>
                       
                    </div>
                    <div id="section-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Service Name</th>
                                    <th>Total Bookings</th>
                                    <th>Revenue Generated</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($service = $service_stats->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($service['name']); ?></td>
                                        <td><?php echo $service['bookings']; ?></td>
                                        <td>₱<?php echo number_format($service['revenue'], 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    <script>
        // Prepare monthly data
        const monthlyData = <?php 
            $monthly_array = array();
            $monthly_data->data_seek(0);
            while ($row = $monthly_data->fetch_assoc()) {
                $monthly_array[] = $row;
            }
            echo json_encode(array_reverse($monthly_array));
        ?>;
        
        // Monthly chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyChart = new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: monthlyData.map(d => d.month),
                datasets: [{
                    label: 'Bookings',
                    data: monthlyData.map(d => d.count),
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: true } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
        
        // Service chart
        const serviceCtx = document.getElementById('serviceChart').getContext('2d');
        const colors = ['#667eea', '#764ba2', '#3498db', '#e74c3c', '#f39c12', '#27ae60', '#95a5a6', '#2c3e50'];
        const serviceData = <?php
            $service_array = array();
            $service_stats->data_seek(0);
            while ($row = $service_stats->fetch_assoc()) {
                $service_array[] = $row;
            }
            echo json_encode($service_array);
        ?>;
        
        const serviceChart = new Chart(serviceCtx, {
            type: 'doughnut',
            data: {
                labels: serviceData.map(s => s.name),
                datasets: [{
                    data: serviceData.map(s => s.bookings),
                    backgroundColor: colors.slice(0, serviceData.length)
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });

        /**
         * Prints a specific section (non-canvas elements like tables/stat cards).
         */
        function printSection(sectionId) {
            const sectionEl = document.getElementById(sectionId);
            const sectionHTML = sectionEl.outerHTML;
            const title = sectionId === 'section-stats'
                ? 'Overview Statistics'
                : 'Service Performance';

            openPrintWindow(title, sectionHTML);
        }

        /**
         * Prints a chart section by converting the canvas to an image first.
         */
        function printChart(sectionId, title) {
            const sectionEl = document.getElementById(sectionId);
            const canvas = sectionEl.querySelector('canvas');

            // Convert canvas to a static image for printing
            const imgSrc = canvas.toDataURL('image/png');
            const imgHTML = `<img src="${imgSrc}" style="max-width:100%; height:auto;" />`;

            openPrintWindow(title, imgHTML);
        }

        /**
         * Opens a minimal print window with salon branding and the provided HTML.
         */
        function openPrintWindow(title, bodyHTML) {
            const printWindow = window.open('', '_blank', 'width=900,height=650');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <title>${title} - ABING'S E-BOOKING SALON</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 30px; color: #333; }
                        h1 { color: #667eea; margin-bottom: 4px; }
                        .meta { font-size: 13px; color: #888; margin-bottom: 24px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                        th { background: #667eea; color: white; padding: 10px; text-align: left; }
                        td { padding: 9px 10px; border-bottom: 1px solid #eee; }
                        tr:nth-child(even) td { background: #f7f8fc; }
                        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 10px; }
                        .stat-card { border: 1px solid #ddd; border-radius: 8px; padding: 16px; text-align: center; }
                        .stat-card h3 { font-size: 13px; color: #666; margin: 0 0 8px; }
                        .stat-card .number { font-size: 28px; font-weight: bold; color: #667eea; }
                        img { max-width: 100%; }
                        @media print { body { padding: 15px; } }
                    </style>
                </head>
                <body>
                    <h1>🏛 ABING'S E-BOOKING SALON</h1>
                    <div class="meta">
                        Report: <strong>${title}</strong> &nbsp;|&nbsp;
                        Printed on: <strong>${new Date().toLocaleString()}</strong>
                    </div>
                    ${bodyHTML}
                    <script>
                        window.onload = function() {
                            window.print();
                            window.onafterprint = function() { window.close(); };
                        };
                    <\/script>
                </body>
                </html>
            `);
            printWindow.document.close();
        }
    </script>
</body>
</html>