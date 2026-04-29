<?php
// Admin Inventory Management
require_once '../includes/config.php';
require_once '../includes/functions.php';

checkAdminLogin();

// ── Handle add/edit product ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'save_product') {
    $name        = sanitizeInput($_POST['name']);
    $description = sanitizeInput($_POST['description']);
    $price       = sanitizeInput($_POST['price']);
    $stock       = sanitizeInput($_POST['stock']);
    $id          = isset($_POST['id']) ? sanitizeInput($_POST['id']) : null;

    // ── Handle image upload ──────────────────────────────────────────────────
    $image_sql_part = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
        $file_type     = $_FILES['image']['type'];
        $file_size     = $_FILES['image']['size'];

        if (!in_array($file_type, $allowed_types)) {
            $message      = 'Invalid file type. Only JPG, PNG, WEBP, GIF are allowed.';
            $message_type = 'error';
        } elseif ($file_size > 5 * 1024 * 1024) { // 5MB limit
            $message      = 'File too large. Max size is 5MB.';
            $message_type = 'error';
        } else {
            $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename  = 'product_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $dest      = '../uploads/products/' . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                // If editing, delete old image
                if ($id) {
                    $old = $conn->query("SELECT image FROM inventory WHERE id = $id")->fetch_assoc();
                    if (!empty($old['image']) && file_exists('../uploads/products/' . $old['image'])) {
                        unlink('../uploads/products/' . $old['image']);
                    }
                }
                $image_sql_part = ", image = '$filename'";
            } else {
                $message      = 'Failed to upload image. Check folder permissions.';
                $message_type = 'error';
            }
        }
    }

    if (!isset($message_type) || $message_type !== 'error') {
        if ($id) {
            $sql     = "UPDATE inventory SET name = '$name', description = '$description', price = $price, stock = $stock$image_sql_part WHERE id = $id";
            $message = 'Product updated successfully!';
        } else {
            // strip the leading ", " from image_sql_part for INSERT
            $image_col = '';
            $image_val = '';
            if ($image_sql_part) {
                preg_match("/image = '(.+?)'/", $image_sql_part, $m);
                $image_col = ", image";
                $image_val = ", '" . $m[1] . "'";
            }
            $sql     = "INSERT INTO inventory (name, description, price, stock$image_col) VALUES ('$name', '$description', $price, $stock$image_val)";
            $message = 'Product added successfully!';
        }

        if ($conn->query($sql)) {
            $message_type = 'success';
        } else {
            $message      = 'Database error: ' . $conn->error;
            $message_type = 'error';
        }
    }
}

// ── Handle delete product ───────────────────────────────────────────────────
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id  = sanitizeInput($_GET['id']);
    $old = $conn->query("SELECT image FROM inventory WHERE id = $id")->fetch_assoc();
    if (!empty($old['image']) && file_exists('../uploads/products/' . $old['image'])) {
        unlink('../uploads/products/' . $old['image']);
    }
    $sql = "DELETE FROM inventory WHERE id = $id";
    if ($conn->query($sql)) {
        $message      = 'Product deleted successfully!';
        $message_type = 'success';
    } else {
        $message      = 'Error deleting product: ' . $conn->error;
        $message_type = 'error';
    }
}

// ── Fetch data ───────────────────────────────────────────────────────────────
$products = $conn->query("SELECT * FROM inventory ORDER BY name")->fetch_all(MYSQLI_ASSOC);

$edit_product = null;
if (isset($_GET['edit']) && isset($_GET['id'])) {
    $id = sanitizeInput($_GET['id']);
    $edit_product = $conn->query("SELECT * FROM inventory WHERE id = $id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - ABING'S E-BOOKING SALON</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        /* ── Inventory items ── */
        .inventory-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px;
            border: 1px solid #eee;
            border-radius: 12px;
            margin-bottom: 12px;
            background: #fff;
            transition: box-shadow 0.2s;
        }
        .inventory-item:hover { box-shadow: 0 4px 14px rgba(0,0,0,0.09); }
        .inventory-item-thumb {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            flex-shrink: 0;
            background: #f5f5f5;
        }
        .inventory-item-thumb-placeholder {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            background: #fef9e7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .inventory-item-body { flex: 1; }
        .inventory-item-body strong { font-size: 15px; display: block; }
        .inventory-item-body p { margin: 3px 0; font-size: 13px; color: #666; }
        .inventory-meta { font-size: 12px !important; color: #999 !important; }
        .inventory-actions { display: flex; gap: 6px; }
        .stock-badge {
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 600;
        }
        .stock-low { background: #fff3e0; color: #ff9800; }
        .stock-out { background: #ffebee; color: #f44336; }
        .stock-ok  { background: #e8f5e9; color: #4caf50; }

        /* ── Image upload widget ── */
        .img-upload-wrap {
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 18px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
            position: relative;
        }
        .img-upload-wrap:hover { border-color: #667eea; background: #f5f7ff; }
        .img-upload-wrap input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .img-upload-preview {
            width: 100%;
            max-height: 180px;
            object-fit: contain;
            border-radius: 8px;
            margin-bottom: 8px;
            display: none;
        }
        .img-upload-icon { font-size: 36px; margin-bottom: 6px; }
        .img-upload-label { font-size: 13px; color: #888; }
        .img-upload-label strong { color: #667eea; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <div class="top-navbar">
                <h1>Inventory Management</h1>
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

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px;">
                    <!-- Add / Edit Form -->
                    <div class="form-section">
                        <h3><?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?></h3>
                        <form method="POST" class="service-form" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="save_product">
                            <?php if ($edit_product): ?>
                                <input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>">
                            <?php endif; ?>

                            <div class="form-group">
                                <label for="name">Product Name *</label>
                                <input type="text" id="name" name="name" required
                                       value="<?php echo $edit_product ? htmlspecialchars($edit_product['name']) : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" rows="3"><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="price">Price (₱) *</label>
                                <input type="number" id="price" name="price" required min="0" step="0.01"
                                       value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label for="stock">Initial Stock *</label>
                                <input type="number" id="stock" name="stock" required min="0"
                                       value="<?php echo $edit_product ? $edit_product['stock'] : '0'; ?>">
                            </div>

                            <!-- ── Image upload ── -->
                            <div class="form-group">
                                <label>Product Image</label>
                                <div class="img-upload-wrap" id="uploadWrap">
                                    <input type="file" name="image" id="imageInput" accept="image/*" onchange="previewImage(event)">
                                    <?php if ($edit_product && !empty($edit_product['image'])): ?>
                                        <img id="imgPreview" class="img-upload-preview"
                                             src="../uploads/products/<?php echo htmlspecialchars($edit_product['image']); ?>"
                                             alt="Current Image"
                                             style="display:block;">
                                        <p class="img-upload-label" id="uploadHint" style="margin-top:6px;">Click to change image</p>
                                    <?php else: ?>
                                        <img id="imgPreview" class="img-upload-preview" src="" alt="Preview">
                                        <div class="img-upload-icon" id="uploadIcon">🖼️</div>
                                        <p class="img-upload-label" id="uploadHint">
                                            <strong>Click to upload</strong> or drag &amp; drop<br>
                                            <span style="font-size:11px;">JPG, PNG, WEBP, GIF · Max 5MB</span>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit">
                                <?php echo $edit_product ? '💾 Update Product' : '➕ Add Product'; ?>
                            </button>
                            <?php if ($edit_product): ?>
                                <a href="inventory.php" class="btn-cancel">Cancel</a>
                            <?php endif; ?>
                        </form>
                    </div>

                    <!-- Products List -->
                    <div class="services-list">
                        <h3>Products List</h3>
                        <div class="list-items">
                            <?php foreach ($products as $product):
                                $stock_class = 'stock-ok';
                                if ($product['stock'] == 0) $stock_class = 'stock-out';
                                elseif ($product['stock'] < 5) $stock_class = 'stock-low';
                                $has_img = !empty($product['image']) && file_exists('../uploads/products/' . $product['image']);
                            ?>
                            <div class="inventory-item">
                                <?php if ($has_img): ?>
                                    <img class="inventory-item-thumb"
                                         src="../uploads/products/<?php echo htmlspecialchars($product['image']); ?>"
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <div class="inventory-item-thumb-placeholder">🛍️</div>
                                <?php endif; ?>
                                <div class="inventory-item-body">
                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                                    <p class="inventory-meta">
                                        ₱<?php echo number_format($product['price'], 2); ?>
                                        &nbsp;|&nbsp;
                                        <span class="stock-badge <?php echo $stock_class; ?>">
                                            Stock: <?php echo $product['stock']; ?>
                                        </span>
                                    </p>
                                </div>
                                <div class="inventory-actions">
                                    <a href="inventory.php?edit=1&id=<?php echo $product['id']; ?>" class="action-btn btn-edit">Edit</a>
                                    <a href="inventory.php?action=delete&id=<?php echo $product['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Delete this product?')">Delete</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php if (empty($products)): ?>
                                <p style="text-align:center; color:#999; margin-top:20px;">No products found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file    = event.target.files[0];
            const preview = document.getElementById('imgPreview');
            const icon    = document.getElementById('uploadIcon');
            const hint    = document.getElementById('uploadHint');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (icon) icon.style.display = 'none';
                    if (hint) hint.textContent = file.name;
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>
