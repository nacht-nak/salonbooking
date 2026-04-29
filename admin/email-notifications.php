<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Check admin login
checkAdminLogin();

$action = isset($_POST['action']) ? sanitizeInput($_POST['action']) : '';
$success_msg = '';
$error_msg = '';

// Handle test email
if ($action === 'send_test_email') {
    $test_email = isset($_POST['test_email']) ? sanitizeInput($_POST['test_email']) : '';
    
    if (isValidEmail($test_email)) {
        $subject = 'Salon Booking System - Test Email';
        $body = '<h2>Email Notification Test</h2><p>If you received this email, your email notification system is working correctly!</p><p><strong>Test Details:</strong></p><ul><li>Sent at: ' . date('Y-m-d H:i:s') . '</li><li>Test Email: ' . htmlspecialchars($test_email) . '</li><li>System: Salon Booking System</li></ul><p>You can now receive booking notifications!</p>';
        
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
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .email-section {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .status-sent { color: #28a745; font-weight: bold; }
        .status-pending { color: #ffc107; font-weight: bold; }
        .status-failed { color: #dc3545; font-weight: bold; }
        
        .tabs { border-bottom: 2px solid #eee; margin-bottom: 20px; display: flex; gap: 10px; }
        .tab-btn { padding: 10px 20px; border: none; background: none; cursor: pointer; font-weight: 600; color: #666; transition: 0.2s; border-radius: 5px 5px 0 0; }
        .tab-btn.active { color: #667eea; border-bottom: 3px solid #667eea; background: rgba(102, 126, 234, 0.05); }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        .badge { padding: 3px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
        .badge-high { background: #fee2e2; color: #ef4444; }
        .badge-normal { background: #fef3c7; color: #d97706; }
        .badge-low { background: #ecfdf5; color: #10b981; }
        .badge-sent { background: #d1fae5; color: #059669; }
        .badge-failed { background: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content">
            <div class="top-navbar">
                <h1>Email Notifications</h1>
                <div class="user-menu">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
                </div>
            </div>
            
            <div class="content">
                <?php if ($success_msg): ?>
                    <div class="alert alert-success"><?php echo $success_msg; ?></div>
                <?php endif; ?>
                
                <?php if ($error_msg): ?>
                    <div class="alert alert-error"><?php echo $error_msg; ?></div>
                <?php endif; ?>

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

                <div class="email-section">
                    <h3>Test Email Configuration</h3>
                    <form method="POST" style="display: flex; gap: 15px; align-items: flex-end;">
                        <input type="hidden" name="action" value="send_test_email">
                        <div class="form-group" style="flex: 1; margin-bottom: 0;">
                            <label>Recipient Email</label>
                            <input type="email" name="test_email" required placeholder="name@example.com">
                        </div>
                        <button type="submit" class="btn-submit" style="width: auto; padding: 10px 25px;">Send Test Email</button>
                    </form>
                </div>

                <div class="tabs">
                    <button class="tab-btn active" onclick="switchTab(event, 'pending')">Queue (<?php echo count($pending_emails); ?>)</button>
                    <button class="tab-btn" onclick="switchTab(event, 'activity')">Activity Log</button>
                </div>

                <div id="pending" class="tab-content active">
                    <div class="email-section">
                        <h3>Pending Messages</h3>
                        <?php if (!empty($pending_emails)): ?>
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Recipient</th>
                                        <th>Subject</th>
                                        <th>Priority</th>
                                        <th>Attempts</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pending_emails as $email): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($email['to_email']); ?></td>
                                            <td><?php echo htmlspecialchars($email['subject']); ?></td>
                                            <td><span class="badge badge-<?php echo strtolower($email['priority']); ?>"><?php echo ucfirst($email['priority']); ?></span></td>
                                            <td><?php echo $email['attempts']; ?>/3</td>
                                            <td><?php echo date('Y-m-d H:i', strtotime($email['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p>No pending emails in the queue.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div id="activity" class="tab-content">
                    <div class="email-section">
                        <h3>Recent Activity</h3>
                        <?php if (!empty($activity)): ?>
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Recipient</th>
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
                                            <td><?php echo htmlspecialchars(substr($log['subject'], 0, 40)); ?>...</td>
                                            <td><span class="badge badge-<?php echo strtolower($log['status']); ?>"><?php echo ucfirst($log['status']); ?></span></td>
                                            <td><?php echo htmlspecialchars($log['method']); ?></td>
                                            <td><?php echo date('Y-m-d H:i', strtotime($log['timestamp'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p>No email log entries found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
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
