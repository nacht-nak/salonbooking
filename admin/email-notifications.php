<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

// Check admin login
checkAdminLogin();

$page = isset($_GET['page']) ? sanitizeInput($_GET['page']) : 'activity';
$action = isset($_POST['action']) ? sanitizeInput($_POST['action']) : '';

// Handle test email
if ($action === 'send_test_email') {
    $test_email = isset($_POST['test_email']) ? sanitizeInput($_POST['test_email']) : '';
    
    if (isValidEmail($test_email)) {
        $subject = 'Salon Booking System - Test Email';
        $body = '<h2>Email Notification Test</h2>
        <p>If you received this email, your email notification system is working correctly!</p>
        <p><strong>Test Details:</strong></p>
        <ul>
            <li>Sent at: ' . date('Y-m-d H:i:s') . '</li>
            <li>Test Email: ' . htmlspecialchars($test_email) . '</li>
            <li>System: Salon Booking System</li>
        </ul>
        <p>You can now receive booking notifications!</p>';
        
        queueEmail($test_email, $subject, $body, 'high');
        $success_msg = 'Test email queued and sent to ' . htmlspecialchars($test_email);
    } else {
        $error_msg = 'Invalid email address';
    }
}

// Get email activity
$activity = [];
$sql = "SELECT * FROM email_log ORDER BY timestamp DESC LIMIT 100";
$result = $conn->query($sql);
if ($result) {
    $activity = $result->fetch_all(MYSQLI_ASSOC);
}

// Get queue status
$queue_stats = [];
$sql = "SELECT status, COUNT(*) as count FROM email_queue GROUP BY status";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $queue_stats[$row['status']] = $row['count'];
    }
}

// Get pending emails
$pending_emails = [];
$sql = "SELECT * FROM email_queue WHERE status = 'pending' ORDER BY priority DESC, created_at ASC LIMIT 20";
$result = $conn->query($sql);
if ($result) {
    $pending_emails = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Notifications - Salon Admin</title>
    <link rel="stylesheet" href="../../css/admin.css">
    <style>
        .email-section {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .stat-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
        }
        .stat-label {
            color: #666;
            margin-top: 10px;
        }
        .status-sent { color: #28a745; }
        .status-pending { color: #ffc107; }
        .status-failed { color: #dc3545; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .badge {
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            color: white;
        }
        .badge-sent { background-color: #28a745; }
        .badge-pending { background-color: #ffc107; color: black; }
        .badge-failed { background-color: #dc3545; }
        .form-group {
            margin: 15px 0;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .btn {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .tabs {
            display: flex;
            gap: 10px;
            margin: 20px 0;
            border-bottom: 2px solid #ddd;
        }
        .tab-btn {
            padding: 10px 20px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            color: #666;
            border-bottom: 3px solid transparent;
        }
        .tab-btn.active {
            color: #007bff;
            border-bottom-color: #007bff;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Email Notifications</h1>
        
        <?php if (isset($success_msg)): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error_msg)): ?>
            <div class="alert alert-error"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="email-section">
            <h2>Email Queue Status</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number status-sent"><?php echo $queue_stats['sent'] ?? 0; ?></div>
                    <div class="stat-label">Sent Emails</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number status-pending"><?php echo $queue_stats['pending'] ?? 0; ?></div>
                    <div class="stat-label">Pending Emails</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number status-failed"><?php echo $queue_stats['failed'] ?? 0; ?></div>
                    <div class="stat-label">Failed Emails</div>
                </div>
            </div>
        </div>

        <!-- Test Email -->
        <div class="email-section">
            <h2>Test Email Notification</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="test_email">Test Email Address:</label>
                    <input type="email" id="test_email" name="test_email" required placeholder="your@email.com">
                </div>
                <button type="submit" name="action" value="send_test_email" class="btn">Send Test Email</button>
            </form>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab(event, 'pending')">Pending Emails (<?php echo count($pending_emails); ?>)</button>
            <button class="tab-btn" onclick="switchTab(event, 'activity')">Activity Log (Last 100)</button>
        </div>

        <!-- Pending Emails Tab -->
        <div id="pending" class="tab-content active email-section">
            <h2>Pending Emails</h2>
            <?php if (!empty($pending_emails)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>To</th>
                            <th>Subject</th>
                            <th>Priority</th>
                            <th>Attempts</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_emails as $email): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($email['to_email']); ?></td>
                                <td><?php echo htmlspecialchars($email['subject']); ?></td>
                                <td><span class="badge badge-<?php echo $email['priority']; ?>"><?php echo ucfirst($email['priority']); ?></span></td>
                                <td><?php echo $email['attempts']; ?>/3</td>
                                <td><?php echo date('Y-m-d H:i:s', strtotime($email['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>✓ No pending emails. All caught up!</p>
            <?php endif; ?>
        </div>

        <!-- Activity Log Tab -->
        <div id="activity" class="tab-content email-section">
            <h2>Email Activity Log</h2>
            <?php if (!empty($activity)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>To</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Method</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activity as $log): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($log['to_email']); ?></td>
                                <td><?php echo htmlspecialchars(substr($log['subject'], 0, 50)); ?></td>
                                <td><span class="badge badge-<?php echo $log['status']; ?>"><?php echo ucfirst($log['status']); ?></span></td>
                                <td><?php echo htmlspecialchars($log['method']); ?></td>
                                <td><?php echo date('Y-m-d H:i:s', strtotime($log['timestamp'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No email activity recorded yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function switchTab(evt, tabName) {
            var i, tabcontent, tabbuttons;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }
            tabbuttons = document.getElementsByClassName("tab-btn");
            for (i = 0; i < tabbuttons.length; i++) {
                tabbuttons[i].classList.remove("active");
            }
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }
    </script>
</body>
</html>
