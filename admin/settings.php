<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Check admin login
checkAdminLogin();

$success_msg = '';
$error_msg = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_settings') {
        $settings = [
            'smtp_host' => $_POST['smtp_host'] ?? '',
            'smtp_port' => $_POST['smtp_port'] ?? '',
            'smtp_user' => $_POST['smtp_user'] ?? '',
            'smtp_pass' => $_POST['smtp_pass'] ?? '',
            'from_email' => $_POST['from_email'] ?? '',
            'from_name' => $_POST['from_name'] ?? '',
            'salon_name' => $_POST['salon_name'] ?? '',
            'salon_email' => $_POST['salon_email'] ?? '',
            'salon_phone' => $_POST['salon_phone'] ?? '',
            'salon_address' => $_POST['salon_address'] ?? '',
            'salon_name_top' => $_POST['salon_name_top'] ?? "ABBING'S",
            'salon_name_bottom' => $_POST['salon_name_bottom'] ?? "SALON",
            'hero_slide_1' => $_POST['hero_slide_1'] ?? '',
            'hero_slide_2' => $_POST['hero_slide_2'] ?? '',
            'hero_slide_3' => $_POST['hero_slide_3'] ?? '',
            'google_client_id' => $_POST['google_client_id'] ?? '',
            'google_client_secret' => $_POST['google_client_secret'] ?? '',
            'google_refresh_token' => $_POST['google_refresh_token'] ?? ''
        ];

        // Handle File Uploads (Attachments)
        for ($i = 1; $i <= 3; $i++) {
            $file_key = "hero_slide_upload_$i";
            if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES[$file_key]['name'], PATHINFO_EXTENSION);
                $new_filename = "slide_{$i}_" . time() . "." . $ext;
                if (move_uploaded_file($_FILES[$file_key]['tmp_name'], __DIR__ . "/../images/uploads/" . $new_filename)) {
                    $settings["hero_slide_$i"] = "images/uploads/" . $new_filename;
                }
            }
        }
        
        $all_success = true;
        foreach ($settings as $key => $value) {
            if ($key === 'smtp_pass' && empty($value)) {
                continue; // Skip updating password if empty
            }
            if (!updateSetting($key, $value)) {
                $all_success = false;
            }
        }
        
        if ($all_success) {
            $success_msg = 'Settings updated successfully!';
        } else {
            $error_msg = 'Some settings failed to update.';
        }
    }
}

// Fetch current settings
$current_settings = [
    'smtp_host' => getSetting('smtp_host', 'smtp.gmail.com'),
    'smtp_port' => getSetting('smtp_port', '587'),
    'smtp_user' => getSetting('smtp_user', ''),
    'smtp_pass' => getSetting('smtp_pass', ''),
    'from_email' => getSetting('from_email', ''),
    'from_name' => getSetting('from_name', 'Salon Booking System'),
    'salon_name' => getSetting('salon_name', 'Premium Salon'),
    'salon_email' => getSetting('salon_email', ''),
    'salon_phone' => getSetting('salon_phone', ''),
    'salon_address' => getSetting('salon_address', ''),
    'salon_name_top' => getSetting('salon_name_top', "ABBING'S"),
    'salon_name_bottom' => getSetting('salon_name_bottom', "SALON"),
    'hero_slide_1' => getSetting('hero_slide_1', 'https://images.unsplash.com/photo-1560066984-138dadb4c035?q=80&w=1920&auto=format&fit=crop'),
    'hero_slide_2' => getSetting('hero_slide_2', 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=1920&auto=format&fit=crop'),
    'hero_slide_3' => getSetting('hero_slide_3', 'https://images.unsplash.com/photo-1562322140-8baeececf3df?q=80&w=1920&auto=format&fit=crop'),
    'google_client_id' => getSetting('google_client_id', ''),
    'google_client_secret' => getSetting('google_client_secret', ''),
    'google_refresh_token' => getSetting('google_refresh_token', '')
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Salon Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; position: fixed; height: 100vh; }
        .sidebar h2 { margin: 0 0 30px 0; font-size: 22px; border-bottom: 2px solid rgba(255, 255, 255, 0.2); padding-bottom: 15px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar li { margin-bottom: 10px; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 12px 15px; border-radius: 5px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255, 255, 255, 0.2); }
        .main-content { margin-left: 250px; flex: 1; background: #f5f5f5; }
        .top-navbar { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); }
        .content { padding: 30px; }
        .settings-card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); margin-bottom: 30px; }
        .settings-card h2 { margin-top: 0; color: #333; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-save { background: #667eea; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: 600; }
        .btn-save:hover { background: #764ba2; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .full-width { grid-column: span 2; }
        .attachment-row { display: flex; gap: 15px; align-items: flex-start; margin-bottom: 25px; background: #fafafa; padding: 15px; border-radius: 8px; border: 1px solid #eee; }
        .attachment-row img { width: 120px; height: 80px; object-fit: cover; border-radius: 4px; border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .attachment-controls { flex: 1; }
        .btn-attach { display: inline-block; padding: 8px 15px; background: #eee; border: 1px solid #ccc; border-radius: 4px; cursor: pointer; font-size: 13px; margin-top: 5px; transition: all 0.2s; }
        .btn-attach:hover { background: #e0e0e0; }
        .file-name { font-size: 11px; color: #888; margin-top: 4px; }
    </style>
    <script>
        function updateFileName(input, id) {
            const fileName = input.files[0] ? input.files[0].name : '';
            document.getElementById('file_name_' + id).textContent = fileName;
        }
    </script>
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="top-navbar">
                <h1>System Settings</h1>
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

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_settings">
                    
                    <!-- Salon Information -->
                    <div class="settings-card">
                        <h2>Salon Information</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Salon Name</label>
                                <input type="text" name="salon_name" value="<?php echo htmlspecialchars($current_settings['salon_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Contact Phone</label>
                                <input type="text" name="salon_phone" value="<?php echo htmlspecialchars($current_settings['salon_phone']); ?>" required>
                            </div>
                            <div class="form-group full-width">
                                <label>Salon Email (For receiving notifications)</label>
                                <input type="email" name="salon_email" value="<?php echo htmlspecialchars($current_settings['salon_email']); ?>" required>
                            </div>
                            <div class="form-group full-width">
                                <label>Salon Address</label>
                                <input type="text" name="salon_address" value="<?php echo htmlspecialchars($current_settings['salon_address']); ?>" placeholder="Enter Salon Full Address">
                            </div>
                        </div>
                    </div>

                    <!-- Header & Slider Settings -->
                    <div class="settings-card">
                        <h2>Header & Slider Settings</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Logo Text (Top Line)</label>
                                <input type="text" name="salon_name_top" value="<?php echo htmlspecialchars($current_settings['salon_name_top']); ?>" placeholder="e.g. ABBING'S">
                            </div>
                            <div class="form-group">
                                <label>Logo Text (Bottom Line)</label>
                                <input type="text" name="salon_name_bottom" value="<?php echo htmlspecialchars($current_settings['salon_name_bottom']); ?>" placeholder="e.g. SALON">
                            </div>
                            <div class="form-group full-width">
                                <label>Hero Slide 1 (Image Attachment)</label>
                                <div class="attachment-row">
                                    <img src="<?php echo htmlspecialchars($current_settings['hero_slide_1']); ?>" alt="Slide 1">
                                    <div class="attachment-controls">
                                        <input type="text" name="hero_slide_1" value="<?php echo htmlspecialchars($current_settings['hero_slide_1']); ?>" placeholder="Image URL">
                                        <label class="btn-attach" for="slide_upload_1">📎 Attach Picture</label>
                                        <input type="file" name="hero_slide_upload_1" id="slide_upload_1" style="display:none;" onchange="updateFileName(this, 1)">
                                        <div class="file-name" id="file_name_1"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group full-width">
                                <label>Hero Slide 2 (Image Attachment)</label>
                                <div class="attachment-row">
                                    <img src="<?php echo htmlspecialchars($current_settings['hero_slide_2']); ?>" alt="Slide 2">
                                    <div class="attachment-controls">
                                        <input type="text" name="hero_slide_2" value="<?php echo htmlspecialchars($current_settings['hero_slide_2']); ?>" placeholder="Image URL">
                                        <label class="btn-attach" for="slide_upload_2">📎 Attach Picture</label>
                                        <input type="file" name="hero_slide_upload_2" id="slide_upload_2" style="display:none;" onchange="updateFileName(this, 2)">
                                        <div class="file-name" id="file_name_2"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group full-width">
                                <label>Hero Slide 3 (Image Attachment)</label>
                                <div class="attachment-row">
                                    <img src="<?php echo htmlspecialchars($current_settings['hero_slide_3']); ?>" alt="Slide 3">
                                    <div class="attachment-controls">
                                        <input type="text" name="hero_slide_3" value="<?php echo htmlspecialchars($current_settings['hero_slide_3']); ?>" placeholder="Image URL">
                                        <label class="btn-attach" for="slide_upload_3">📎 Attach Picture</label>
                                        <input type="file" name="hero_slide_upload_3" id="slide_upload_3" style="display:none;" onchange="updateFileName(this, 3)">
                                        <div class="file-name" id="file_name_3"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email Settings (SMTP) -->
                    <div class="settings-card">
                        <h2>Email Settings (SMTP)</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>SMTP Host</label>
                                <input type="text" name="smtp_host" value="<?php echo htmlspecialchars($current_settings['smtp_host']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>SMTP Port</label>
                                <input type="text" name="smtp_port" value="<?php echo htmlspecialchars($current_settings['smtp_port']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>SMTP User (Email)</label>
                                <input type="text" name="smtp_user" value="<?php echo htmlspecialchars($current_settings['smtp_user']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>SMTP Password</label>
                                <input type="password" name="smtp_pass" placeholder="Enter new password to update">
                                <small>Leave blank to keep existing password</small>
                            </div>
                            <div class="form-group">
                                <label>From Email</label>
                                <input type="email" name="from_email" value="<?php echo htmlspecialchars($current_settings['from_email']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>From Name</label>
                                <input type="text" name="from_name" value="<?php echo htmlspecialchars($current_settings['from_name']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Google OAuth2 Settings -->
                    <div class="settings-card">
                        <h2>Google OAuth2 Settings (Optional)</h2>
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label>Client ID</label>
                                <input type="text" name="google_client_id" value="<?php echo htmlspecialchars($current_settings['google_client_id']); ?>">
                            </div>
                            <div class="form-group full-width">
                                <label>Client Secret</label>
                                <input type="password" name="google_client_secret" value="<?php echo htmlspecialchars($current_settings['google_client_secret']); ?>">
                            </div>
                            <div class="form-group full-width">
                                <label>Refresh Token</label>
                                <input type="text" name="google_refresh_token" value="<?php echo htmlspecialchars($current_settings['google_refresh_token']); ?>">
                            </div>
                        </div>
                    </div>

                    <div style="text-align: right;">
                        <button type="submit" class="btn-save">Save All Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
