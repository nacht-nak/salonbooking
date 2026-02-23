<?php
// Admin Management
require_once '../includes/config.php';
require_once '../includes/functions.php';

checkAdminLogin();

// Only allow admins to manage other admins
if ($_SESSION['admin_role'] != 'admin') {
    redirect('dashboard.php');
}

// Handle add new admin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_admin') {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'] ?? '';
    $full_name = sanitizeInput($_POST['full_name']);
    $phone = sanitizeInput($_POST['phone']);
    
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = 'All fields are required';
    } else if (!isValidEmail($email)) {
        $error = 'Invalid email address';
    } else {
        // Check if username exists
        $check = $conn->query("SELECT admin_id FROM admins WHERE username = '$username' OR email = '$email'");
        if ($check->num_rows > 0) {
            $error = 'Username or email already exists';
        } else {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO admins (username, email, password_hash, full_name, phone, role, is_active) 
                    VALUES ('$username', '$email', '$password_hash', '$full_name', '$phone', 'staff', 1)";
            
            if ($conn->query($sql)) {
                $success = 'Admin user added successfully!';
            } else {
                $error = 'Error adding admin: ' . $conn->error;
            }
        }
    }
}

// Get all admins
$admins = $conn->query("SELECT admin_id, username, email, full_name, phone, role, is_active FROM admins ORDER BY admin_id DESC");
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
                <li><a href="bookings.php">📅 Bookings</a></li>
                <li><a href="services.php">✂️ Services</a></li>
                <li><a href="admins.php" class="active">👥 Staff Members</a></li>
                <li><a href="reports.php">📈 Reports</a></li>
                <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <h1>Staff Members Management</h1>
                <div class="user-menu">
                    <div class="user-name">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
            
            <!-- Content Area -->
            <div class="content">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <!-- Add Admin Form -->
                    <div class="form-section">
                        <h3>Add New Staff Member</h3>
                        <form method="POST">
                            <input type="hidden" name="action" value="add_admin">
                            
                            <div class="form-group">
                                <label for="full_name">Full Name *</label>
                                <input type="text" id="full_name" name="full_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="username">Username *</label>
                                <input type="text" id="username" name="username" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                            
                            <div class="form-group">
                                <label for="password">Password *</label>
                                <input type="password" id="password" name="password" required>
                            </div>
                            
                            <button type="submit" class="btn-submit">Add Staff Member</button>
                        </form>
                    </div>
                    
                    <!-- Admins List -->
                    <div>
                        <h3>Current Staff Members</h3>
                        <div class="admins-grid">
                            <?php while ($admin = $admins->fetch_assoc()): ?>
                                <div class="admin-card">
                                    <div class="role-badge"><?php echo ucfirst($admin['role']); ?></div>
                                    <h4><?php echo htmlspecialchars($admin['full_name']); ?></h4>
                                    <p><strong>Username:</strong> <?php echo htmlspecialchars($admin['username']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?></p>
                                    <p><strong>Phone:</strong> <?php echo $admin['phone'] ? htmlspecialchars($admin['phone']) : 'N/A'; ?></p>
                                    <p>
                                        <strong>Status:</strong> 
                                        <span style="display: inline-block; padding: 4px 8px; border-radius: 4px; background: <?php echo $admin['is_active'] ? '#e8f8f5' : '#fee'; ?>; color: <?php echo $admin['is_active'] ? '#27ae60' : '#e74c3c'; ?>;">
                                            <?php echo $admin['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </p>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
