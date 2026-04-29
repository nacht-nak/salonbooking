<?php
// Admin Sales Management
require_once '../includes/config.php';
require_once '../includes/functions.php';

checkAdminLogin();

// ── Handle record sale ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'record_sale') {
    $product_id = sanitizeInput($_POST['product_id']);
    $quantity   = sanitizeInput($_POST['quantity']);
    
    // Get product details
    $product = $conn->query("SELECT * FROM inventory WHERE id = $product_id")->fetch_assoc();
    
    if ($product) {
        if ($product['stock'] >= $quantity) {
            $total_price = $product['price'] * $quantity;
            
            // Start transaction
            $conn->begin_transaction();
            try {
                // Record sale
                $sql_sale = "INSERT INTO sales (product_id, quantity, total_price) VALUES ($product_id, $quantity, $total_price)";
                $conn->query($sql_sale);
                
                // Update stock
                $sql_stock = "UPDATE inventory SET stock = stock - $quantity WHERE id = $product_id";
                $conn->query($sql_stock);
                
                $conn->commit();
                $message      = 'Sale recorded successfully!';
                $message_type = 'success';
            } catch (Exception $e) {
                $conn->rollback();
                $message      = 'Error recording sale: ' . $e->getMessage();
                $message_type = 'error';
            }
        } else {
            $message      = 'Insufficient stock for this sale.';
            $message_type = 'error';
        }
    } else {
        $message      = 'Invalid product selected.';
        $message_type = 'error';
    }
}

// ── Handle delete sale ─────────────────────────────────────────────────────
if (isset($_GET['action']) && $_GET['action'] == 'delete_sale' && isset($_GET['id'])) {
    $sale_id = sanitizeInput($_GET['id']);
    
    // Get sale details to restore stock
    $sale = $conn->query("SELECT * FROM sales WHERE id = $sale_id")->fetch_assoc();
    if ($sale) {
        $conn->begin_transaction();
        try {
            // Restore stock
            $conn->query("UPDATE inventory SET stock = stock + {$sale['quantity']} WHERE id = {$sale['product_id']}");
            // Delete sale
            $conn->query("DELETE FROM sales WHERE id = $sale_id");
            
            $conn->commit();
            $message      = 'Sale record deleted and stock restored.';
            $message_type = 'success';
        } catch (Exception $e) {
            $conn->rollback();
            $message      = 'Error deleting sale.';
            $message_type = 'error';
        }
    }
}

// ── Fetch data ───────────────────────────────────────────────────────────────
$sales = $conn->query("SELECT s.*, i.name as product_name FROM sales s JOIN inventory i ON s.product_id = i.id ORDER BY s.sale_date DESC")->fetch_all(MYSQLI_ASSOC);
$products = $conn->query("SELECT * FROM inventory WHERE stock > 0 ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Management - ABING'S E-BOOKING SALON</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .sale-item {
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
        .sale-item:hover { box-shadow: 0 4px 14px rgba(0,0,0,0.09); }
        .sale-item-body { flex: 1; }
        .sale-item-body strong { font-size: 15px; display: block; }
        .sale-item-body p { margin: 3px 0; font-size: 13px; color: #666; }
        .sale-meta { font-size: 12px !important; color: #999 !important; }
        .total-price { font-weight: bold; color: #667eea; font-size: 16px; }
        .sale-actions { display: flex; gap: 6px; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <div class="top-navbar">
                <h1>Sales Management</h1>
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

                <div style="display:grid;grid-template-columns:350px 1fr;gap:30px;">
                    <!-- Record Sale Form -->
                    <div class="form-section">
                        <h3>Record New Sale</h3>
                        <form method="POST" class="service-form">
                            <input type="hidden" name="action" value="record_sale">
                            
                            <div class="form-group">
                                <label for="product_id">Select Product *</label>
                                <select id="product_id" name="product_id" required>
                                    <option value="">-- Select Product --</option>
                                    <?php foreach ($products as $product): ?>
                                    <option value="<?php echo $product['id']; ?>" data-price="<?php echo $product['price']; ?>" data-stock="<?php echo $product['stock']; ?>">
                                        <?php echo htmlspecialchars($product['name']); ?> (₱<?php echo number_format($product['price'], 2); ?>) - Stock: <?php echo $product['stock']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="quantity">Quantity *</label>
                                <input type="number" id="quantity" name="quantity" required min="1" value="1">
                            </div>

                            <div class="form-group">
                                <label>Total Price: <span id="display-total" class="total-price">₱0.00</span></label>
                            </div>

                            <button type="submit" class="btn-submit">➕ Record Sale</button>
                        </form>
                    </div>

                    <!-- Sales History -->
                    <div class="services-list">
                        <h3>Recent Sales</h3>
                        <div class="list-items">
                            <?php foreach ($sales as $sale): ?>
                            <div class="sale-item">
                                <div class="sale-item-body">
                                    <strong><?php echo htmlspecialchars($sale['product_name']); ?></strong>
                                    <p>Qty: <?php echo $sale['quantity']; ?> &nbsp;|&nbsp; ₱<?php echo number_format($sale['total_price'] / $sale['quantity'], 2); ?> per unit</p>
                                    <p class="sale-meta"><?php echo date('M d, Y h:i A', strtotime($sale['sale_date'])); ?></p>
                                </div>
                                <div style="text-align: right; margin-right: 20px;">
                                    <span class="total-price">₱<?php echo number_format($sale['total_price'], 2); ?></span>
                                </div>
                                <div class="sale-actions">
                                    <a href="sales.php?action=delete_sale&id=<?php echo $sale['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Delete this sale record? It will restore the stock.')">Delete</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php if (empty($sales)): ?>
                                <p style="text-align:center; color:#999; margin-top:20px;">No sales recorded yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const productIdSelect = document.getElementById('product_id');
        const quantityInput = document.getElementById('quantity');
        const totalDisplay = document.getElementById('display-total');

        function updateTotal() {
            const selectedOption = productIdSelect.options[productIdSelect.selectedIndex];
            if (selectedOption && selectedOption.dataset.price) {
                const price = parseFloat(selectedOption.dataset.price);
                const quantity = parseInt(quantityInput.value) || 0;
                const total = price * quantity;
                totalDisplay.textContent = '₱' + total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                
                const stock = parseInt(selectedOption.dataset.stock);
                if (quantity > stock) {
                    quantityInput.style.borderColor = '#f44336';
                } else {
                    quantityInput.style.borderColor = '#ddd';
                }
            } else {
                totalDisplay.textContent = '₱0.00';
            }
        }

        productIdSelect.addEventListener('change', updateTotal);
        quantityInput.addEventListener('input', updateTotal);
    </script>
</body>
</html>
