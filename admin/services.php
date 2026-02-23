<?php
// Admin Services Management
require_once '../includes/config.php';
require_once '../includes/functions.php';

checkAdminLogin();

// ── Upload directory setup ──────────────────────────────────────────────────
$upload_dir = '../uploads/services/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// ── Handle add/edit service ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = sanitizeInput($_POST['name']);
    $description = sanitizeInput($_POST['description']);
    $duration    = sanitizeInput($_POST['duration']);
    $price       = sanitizeInput($_POST['price']);
    $category    = sanitizeInput($_POST['category']);
    $service_id  = isset($_POST['service_id']) ? sanitizeInput($_POST['service_id']) : null;

    // ── Image upload handling ──────────────────────────────────────────────
    $image_sql_part  = '';   // extra SQL fragment when image is uploaded
    $uploaded_image  = '';   // filename of newly uploaded image

    if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] === UPLOAD_ERR_OK) {
        $file      = $_FILES['service_image'];
        $allowed   = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size  = 5 * 1024 * 1024; // 5 MB

        if (!in_array($file['type'], $allowed)) {
            $message      = 'Invalid file type. Please upload a JPG, PNG, GIF, or WEBP image.';
            $message_type = 'error';
        } elseif ($file['size'] > $max_size) {
            $message      = 'Image is too large. Maximum allowed size is 5 MB.';
            $message_type = 'error';
        } else {
            $ext            = pathinfo($file['name'], PATHINFO_EXTENSION);
            $new_filename   = 'service_' . time() . '_' . mt_rand(1000, 9999) . '.' . strtolower($ext);
            $destination    = $upload_dir . $new_filename;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $uploaded_image = $new_filename;
                $image_sql_part = ", image = '" . $conn->real_escape_string($new_filename) . "'";

                // Delete old image when editing
                if ($service_id) {
                    $old = $conn->query("SELECT image FROM services WHERE service_id = " . (int)$service_id)->fetch_assoc();
                    if (!empty($old['image']) && file_exists($upload_dir . $old['image'])) {
                        unlink($upload_dir . $old['image']);
                    }
                }
            } else {
                $message      = 'Failed to move uploaded file. Check server write permissions.';
                $message_type = 'error';
            }
        }
    }

    // ── Only run SQL when there is no upload error ─────────────────────────
    if (!isset($message_type) || $message_type !== 'error') {
        if ($service_id) {
            $sql     = "UPDATE services SET name = '$name', description = '$description', duration = $duration, price = $price, category = '$category'$image_sql_part WHERE service_id = $service_id";
            $message = 'Service updated successfully!';
        } else {
            $sql     = "INSERT INTO services (name, description, duration, price, category, is_active$( $uploaded_image ? ', image' : '' )) VALUES ('$name', '$description', $duration, $price, '$category', 1" . ($uploaded_image ? ", '" . $conn->real_escape_string($uploaded_image) . "'" : '') . ")";
            // Cleaner inline build:
            if ($uploaded_image) {
                $sql = "INSERT INTO services (name, description, duration, price, category, is_active, image) VALUES ('$name', '$description', $duration, $price, '$category', 1, '" . $conn->real_escape_string($uploaded_image) . "')";
            } else {
                $sql = "INSERT INTO services (name, description, duration, price, category, is_active) VALUES ('$name', '$description', $duration, $price, '$category', 1)";
            }
            $message = 'Service added successfully!';
        }

        if ($conn->query($sql)) {
            $message_type = 'success';
        } else {
            $message      = 'Database error: ' . $conn->error;
            $message_type = 'error';
        }
    }
}

// ── Handle delete image ──────────────────────────────────────────────────────
if (isset($_GET['action']) && $_GET['action'] == 'remove_image' && isset($_GET['id'])) {
    $service_id = (int)sanitizeInput($_GET['id']);
    $row        = $conn->query("SELECT image FROM services WHERE service_id = $service_id")->fetch_assoc();
    if (!empty($row['image']) && file_exists($upload_dir . $row['image'])) {
        unlink($upload_dir . $row['image']);
    }
    $conn->query("UPDATE services SET image = NULL WHERE service_id = $service_id");
    header('Location: services.php?edit=1&id=' . $service_id . '&removed=1');
    exit;
}

// ── Handle deactivate (soft-delete) service ──────────────────────────────────
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $service_id = sanitizeInput($_GET['id']);
    $sql        = "UPDATE services SET is_active = 0 WHERE service_id = $service_id";

    if ($conn->query($sql)) {
        $message      = 'Service deactivated successfully!';
        $message_type = 'success';
    } else {
        $message      = 'Error deactivating service';
        $message_type = 'error';
    }
}

// ── Fetch data ───────────────────────────────────────────────────────────────
$services    = getAllServices();
$edit_service = null;
if (isset($_GET['edit']) && isset($_GET['id'])) {
    $edit_service = getServiceById(sanitizeInput($_GET['id']));
}

// ── Helper: category icon mapping ───────────────────────────────────────────
function getCategoryIcon($category) {
    $icons = [
        'hair'    => ['emoji' => '✂️', 'color' => '#e91e8c', 'bg' => '#fce4f3', 'label' => 'Hair'],
        'nails'   => ['emoji' => '💅', 'color' => '#9c27b0', 'bg' => '#f3e5f5', 'label' => 'Nails'],
        'facial'  => ['emoji' => '🧖', 'color' => '#ff9800', 'bg' => '#fff3e0', 'label' => 'Facial'],
        'massage' => ['emoji' => '💆', 'color' => '#4caf50', 'bg' => '#e8f5e9', 'label' => 'Massage'],
        'makeup'  => ['emoji' => '💄', 'color' => '#f44336', 'bg' => '#ffebee', 'label' => 'Makeup'],
        'waxing'  => ['emoji' => '🕯️', 'color' => '#ff5722', 'bg' => '#fbe9e7', 'label' => 'Waxing'],
        'spa'     => ['emoji' => '🛁', 'color' => '#00bcd4', 'bg' => '#e0f7fa', 'label' => 'Spa'],
    ];
    $key = strtolower(trim($category));
    return $icons[$key] ?? ['emoji' => '🌸', 'color' => '#607d8b', 'bg' => '#eceff1', 'label' => ucfirst($category) ?: 'General'];
}

// ── Helper: image URL for a service ─────────────────────────────────────────
function getServiceImageUrl($service) {
    if (!empty($service['image'])) {
        return '../uploads/services/' . htmlspecialchars($service['image']);
    }
    return null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services Management - ABING'S E-BOOKING SALON</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        /* ── Category / Image Thumbnail ── */
        .service-thumb {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            object-fit: cover;
            flex-shrink: 0;
            border: 2px solid #eee;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .service-thumb:hover { transform: scale(1.06); }

        .category-icon-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 12px;
            font-size: 28px;
            flex-shrink: 0;
            border: 2px dashed transparent;
            position: relative;
            transition: transform 0.2s;
        }
        .category-icon-placeholder:hover { transform: scale(1.06); }
        .category-icon-placeholder::after {
            content: attr(data-label);
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 10px;
            font-weight: 600;
            color: #888;
            white-space: nowrap;
        }

        /* ── Service list items ── */
        .service-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px;
            border: 1px solid #eee;
            border-radius: 12px;
            margin-bottom: 12px;
            background: #fff;
            transition: box-shadow 0.2s;
        }
        .service-item:hover { box-shadow: 0 4px 14px rgba(0,0,0,0.09); }
        .service-item-body { flex: 1; }
        .service-item-body strong { font-size: 15px; }
        .service-item-body p { margin: 3px 0; font-size: 13px; color: #666; }
        .service-meta { font-size: 12px !important; color: #999 !important; }
        .service-actions { display: flex; flex-direction: column; gap: 6px; align-items: flex-end; }

        /* ── Image upload area ── */
        .upload-area {
            border: 2px dashed #d8a0c8;
            border-radius: 12px;
            padding: 18px;
            text-align: center;
            cursor: pointer;
            background: #fdf6fb;
            transition: border-color 0.2s, background 0.2s;
            position: relative;
        }
        .upload-area:hover, .upload-area.dragover {
            border-color: #e91e8c;
            background: #fce4f3;
        }
        .upload-area input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .upload-area .upload-icon { font-size: 32px; margin-bottom: 6px; }
        .upload-area p { margin: 0; font-size: 13px; color: #888; }
        .upload-area strong { color: #e91e8c; }

        /* ── Image preview (before submit) ── */
        #image-preview-container {
            display: none;
            margin-top: 12px;
            position: relative;
            text-align: center;
        }
        #image-preview-container img {
            max-width: 100%;
            max-height: 180px;
            border-radius: 10px;
            border: 2px solid #eee;
            object-fit: cover;
        }
        #remove-preview-btn {
            position: absolute;
            top: 6px;
            right: 6px;
            background: rgba(0,0,0,0.55);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 26px;
            height: 26px;
            cursor: pointer;
            font-size: 14px;
            line-height: 26px;
            text-align: center;
        }

        /* ── Current image (edit mode) ── */
        .current-image-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            background: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        .current-image-wrap img {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        .current-image-wrap .meta { flex: 1; font-size: 13px; color: #555; }
        .current-image-wrap .meta small { display: block; color: #aaa; font-size: 11px; }
        .btn-remove-img {
            font-size: 12px;
            color: #e53935;
            border: 1px solid #e53935;
            border-radius: 6px;
            padding: 4px 10px;
            text-decoration: none;
            background: #fff;
            transition: background 0.15s;
        }
        .btn-remove-img:hover { background: #ffebee; }

        /* ── Category legend ── */
        .category-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            background: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 20px;
            padding: 4px 10px;
        }
        .legend-icon {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        /* ── Icon live preview ── */
        #icon-preview-group { display: none; }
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
                <li><a href="services.php" class="active">✂️ Services</a></li>
                <li><a href="admins.php">👥 Staff Members</a></li>
                <li><a href="reports.php">📈 Reports</a></li>
                <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="top-navbar">
                <h1>Services Management</h1>
                <div class="user-menu">
                    <div class="user-name">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>

            <div class="content">

                <?php if (isset($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['removed'])): ?>
                    <div class="alert alert-success">Service image removed successfully.</div>
                <?php endif; ?>

                <!-- Category Legend -->
                <div class="category-legend">
                    <?php
                    $all_categories = ['Hair', 'Nails', 'Facial', 'Massage', 'Makeup', 'Waxing', 'Spa'];
                    foreach ($all_categories as $cat):
                        $icon = getCategoryIcon($cat);
                    ?>
                    <div class="legend-item">
                        <div class="legend-icon" style="background:<?php echo $icon['bg']; ?>;">
                            <?php echo $icon['emoji']; ?>
                        </div>
                        <span><?php echo $icon['label']; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px;">

                    <!-- ══ Add / Edit Form ══════════════════════════════════ -->
                    <div class="form-section">
                        <h3><?php echo $edit_service ? 'Edit Service' : 'Add New Service'; ?></h3>

                        <!-- IMPORTANT: enctype="multipart/form-data" for file uploads -->
                        <form method="POST" enctype="multipart/form-data" class="service-form">
                            <?php if ($edit_service): ?>
                                <input type="hidden" name="service_id" value="<?php echo $edit_service['service_id']; ?>">
                            <?php endif; ?>

                            <div class="form-group">
                                <label for="name">Service Name *</label>
                                <input type="text" id="name" name="name" required
                                       value="<?php echo $edit_service ? htmlspecialchars($edit_service['name']) : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" rows="3"><?php echo $edit_service ? htmlspecialchars($edit_service['description']) : ''; ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="duration">Duration (minutes) *</label>
                                <input type="number" id="duration" name="duration" required min="15" step="15"
                                       value="<?php echo $edit_service ? $edit_service['duration'] : '30'; ?>">
                            </div>

                            <div class="form-group">
                                <label for="price">Price (₱) *</label>
                                <input type="number" id="price" name="price" required min="0" step="0.01"
                                       value="<?php echo $edit_service ? $edit_service['price'] : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label for="category">Category</label>
                                <select id="category" name="category">
                                    <option value="">-- Select Category --</option>
                                    <?php foreach ($cats as $cat):
                                        $icon     = getCategoryIcon($cat);
                                        $selected = ($edit_service && strtolower($edit_service['category']) === strtolower($cat)) ? 'selected' : '';
                                    ?>
                                    <option value="<?php echo $cat; ?>" <?php echo $selected; ?>>
                                        <?php echo $icon['emoji'] . ' ' . $cat; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Live category icon preview -->
                            <div class="form-group" id="icon-preview-group">
                                <label>Category Icon Preview</label>
                                <div id="icon-preview" style="display:flex;align-items:center;gap:10px;padding:10px;background:#f9f9f9;border-radius:8px;border:1px solid #eee;">
                                    <div id="preview-box" style="width:52px;height:52px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:28px;"></div>
                                    <span id="preview-label" style="font-size:14px;color:#555;font-weight:600;"></span>
                                    <span style="font-size:11px;color:#aaa;margin-left:auto;">Placeholder icon</span>
                                </div>
                            </div>

                            <!-- ── Service Image Upload ─────────────────── -->
                            <div class="form-group">
                                <label>Service Photo <span style="font-size:11px;color:#aaa;">(JPG, PNG, WEBP · max 5 MB)</span></label>

                                <?php if ($edit_service && !empty($edit_service['image'])): ?>
                                <!-- Show existing image when editing -->
                                <div class="current-image-wrap" id="current-image-wrap">
                                    <img src="../uploads/services/<?php echo htmlspecialchars($edit_service['image']); ?>"
                                         alt="Current service image">
                                    <div class="meta">
                                        Current photo
                                        <small><?php echo htmlspecialchars($edit_service['image']); ?></small>
                                        <small style="margin-top:4px;color:#888;">Upload a new photo below to replace it.</small>
                                    </div>
                                    <a href="services.php?action=remove_image&id=<?php echo $edit_service['service_id']; ?>"
                                       class="btn-remove-img"
                                       onclick="return confirm('Remove this photo?')">✕ Remove</a>
                                </div>
                                <?php endif; ?>

                                <!-- Drag-and-drop upload zone -->
                                <div class="upload-area" id="upload-area">
                                    <input type="file" name="service_image" id="service_image"
                                           accept="image/jpeg,image/png,image/gif,image/webp">
                                    <div class="upload-icon">📷</div>
                                    <p><strong>Click to choose</strong> or drag &amp; drop an image here</p>
                                    <p style="margin-top:4px;">JPG · PNG · GIF · WEBP &nbsp;|&nbsp; Max 5 MB</p>
                                </div>

                                <!-- Client-side preview of selected image -->
                                <div id="image-preview-container">
                                    <img id="image-preview-img" src="" alt="Preview">
                                    <button type="button" id="remove-preview-btn" title="Remove selection">✕</button>
                                    <p id="image-preview-name" style="margin-top:6px;font-size:12px;color:#888;"></p>
                                </div>
                            </div>
                            <!-- ── End Image Upload ─────────────────────── -->

                            <button type="submit" class="btn-submit">
                                <?php echo $edit_service ? '💾 Update Service' : '➕ Add Service'; ?>
                            </button>

                            <?php if ($edit_service): ?>
                                <a href="services.php" class="btn-cancel">Cancel</a>
                            <?php endif; ?>
                        </form>
                    </div>

                    <!-- ══ Services List ════════════════════════════════════ -->
                    <div class="services-list">
                        <h3>Services List</h3>
                        <div class="list-items">
                            <?php foreach ($services as $service):
                                $icon      = getCategoryIcon($service['category'] ?? '');
                                $image_url = getServiceImageUrl($service);
                            ?>
                            <div class="service-item">

                                <!-- Thumbnail: real photo or emoji fallback -->
                                <?php if ($image_url): ?>
                                    <img
                                        src="<?php echo $image_url; ?>"
                                        alt="<?php echo htmlspecialchars($service['name']); ?>"
                                        class="service-thumb"
                                        title="<?php echo htmlspecialchars($service['name']); ?>"
                                    >
                                <?php else: ?>
                                    <div
                                        class="category-icon-placeholder"
                                        data-label="<?php echo htmlspecialchars($icon['label']); ?>"
                                        style="background:<?php echo $icon['bg']; ?>;border-color:<?php echo $icon['color']; ?>30;"
                                        title="Category: <?php echo htmlspecialchars($icon['label']); ?>"
                                    ><?php echo $icon['emoji']; ?></div>
                                <?php endif; ?>

                                <div class="service-item-body">
                                    <strong><?php echo htmlspecialchars($service['name']); ?></strong>
                                    <p><?php echo htmlspecialchars($service['description']); ?></p>
                                    <p class="service-meta">
                                        <span style="background:<?php echo $icon['bg']; ?>;color:<?php echo $icon['color']; ?>;padding:1px 7px;border-radius:10px;font-size:11px;">
                                            <?php echo $icon['emoji'] . ' ' . $icon['label']; ?>
                                        </span>
                                        &nbsp;⏱ <?php echo $service['duration']; ?> min
                                        &nbsp;|&nbsp; ₱<?php echo number_format($service['price'], 2); ?>
                                    </p>
                                </div>

                                <div class="service-actions">
                                    <a href="services.php?edit=1&id=<?php echo $service['service_id']; ?>"
                                       class="action-btn btn-edit">Edit</a>
                                    <a href="services.php?action=delete&id=<?php echo $service['service_id']; ?>"
                                       class="action-btn btn-delete"
                                       onclick="return confirm('Deactivate this service?')">Delete</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div><!-- /grid -->
            </div><!-- /content -->
        </div><!-- /main-content -->
    </div><!-- /admin-layout -->

    <script>
    // ── Category icon live preview ────────────────────────────────────────────
    const iconMap = {
        'Hair':    { emoji: '✂️',  color: '#e91e8c', bg: '#fce4f3' },
        'Nails':   { emoji: '💅',  color: '#9c27b0', bg: '#f3e5f5' },
        'Facial':  { emoji: '🧖',  color: '#ff9800', bg: '#fff3e0' },
        'Massage': { emoji: '💆',  color: '#4caf50', bg: '#e8f5e9' },
        'Makeup':  { emoji: '💄',  color: '#f44336', bg: '#ffebee' },
        'Waxing':  { emoji: '🕯️', color: '#ff5722', bg: '#fbe9e7' },
        'Spa':     { emoji: '🛁',  color: '#00bcd4', bg: '#e0f7fa' },
    };

    const select       = document.getElementById('category');
    const previewGroup = document.getElementById('icon-preview-group');
    const previewBox   = document.getElementById('preview-box');
    const previewLabel = document.getElementById('preview-label');

    select.addEventListener('change', function () {
        const val = this.value;
        if (!val) { previewGroup.style.display = 'none'; return; }
        const d = iconMap[val] || { emoji: '🌸', color: '#607d8b', bg: '#eceff1' };
        previewBox.textContent      = d.emoji;
        previewBox.style.background = d.bg;
        previewLabel.textContent    = val + ' category icon';
        previewGroup.style.display  = 'block';
    });
    if (select.value) select.dispatchEvent(new Event('change'));

    // ── Image upload: drag & drop + preview ──────────────────────────────────
    const fileInput        = document.getElementById('service_image');
    const uploadArea       = document.getElementById('upload-area');
    const previewContainer = document.getElementById('image-preview-container');
    const previewImg       = document.getElementById('image-preview-img');
    const previewName      = document.getElementById('image-preview-name');
    const removeBtn        = document.getElementById('remove-preview-btn');

    function showPreview(file) {
        if (!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = e => {
            previewImg.src              = e.target.result;
            previewName.textContent     = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            previewContainer.style.display = 'block';
            uploadArea.style.display       = 'none';
        };
        reader.readAsDataURL(file);
    }

    fileInput.addEventListener('change', function () {
        if (this.files[0]) showPreview(this.files[0]);
    });

    // Drag & drop
    uploadArea.addEventListener('dragover', e => { e.preventDefault(); uploadArea.classList.add('dragover'); });
    uploadArea.addEventListener('dragleave', ()  => uploadArea.classList.remove('dragover'));
    uploadArea.addEventListener('drop', e => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file) {
            // Transfer to file input
            const dt = new DataTransfer();
            dt.items.add(file);
            fileInput.files = dt.files;
            showPreview(file);
        }
    });

    // Remove selected image preview (resets input)
    removeBtn.addEventListener('click', () => {
        fileInput.value            = '';
        previewContainer.style.display = 'none';
        uploadArea.style.display       = 'block';
        previewImg.src             = '';
    });

    // ── File size validation before submit ───────────────────────────────────
    document.querySelector('.service-form').addEventListener('submit', function (e) {
        const file = fileInput.files[0];
        if (file && file.size > 5 * 1024 * 1024) {
            e.preventDefault();
            alert('The selected image exceeds the 5 MB limit. Please choose a smaller file.');
        }
    });
    </script>
</body>
</html>