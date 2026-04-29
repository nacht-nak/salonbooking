<?php
// Admin Sidebar Template
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar -->
<div class="sidebar">
    <h2>🏛 Salon Admin</h2>
    <ul>
        <li><a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">📊 Dashboard</a></li>
        <li><a href="bookings.php" class="<?php echo $current_page == 'bookings.php' ? 'active' : ''; ?>">📅 Bookings</a></li>
        <li><a href="services.php" class="<?php echo $current_page == 'services.php' ? 'active' : ''; ?>">✂️ Services</a></li>
        <li><a href="admins.php" class="<?php echo $current_page == 'admins.php' ? 'active' : ''; ?>">👥 Staff Members</a></li>
        <li><a href="inventory.php" class="<?php echo $current_page == 'inventory.php' ? 'active' : ''; ?>">📦 Inventory</a></li>
        <li><a href="sales.php" class="<?php echo $current_page == 'sales.php' ? 'active' : ''; ?>">💰 Product Sales</a></li>
        <li><a href="income.php" class="<?php echo $current_page == 'income.php' ? 'active' : ''; ?>">🏦 Income Summary</a></li>
        <li><a href="reports.php" class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">📈 Reports</a></li>
        <li><a href="email-notifications.php" class="<?php echo $current_page == 'email-notifications.php' ? 'active' : ''; ?>">✉️ Email Queue</a></li>
        <li><a href="settings.php" class="<?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">⚙️ Settings</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
</div>

<script>
// ADMIN SECURITY SCRIPT
// Traps the back button and disables history hold visibility
(function (global) {
    if(typeof (global) === "undefined") return;
    
    // Constant history state push to drown out previous history
    var preventBack = function () {
        global.history.pushState(null, null, global.location.href);
    };

    preventBack();

    global.onpopstate = function () {
        preventBack();
        // Visual cue or alert can be added here if needed
    };

    // Disable Backspace key from triggering back navigation
    document.addEventListener('keydown', function (e) {
        var el = e.target;
        if (e.key === 'Backspace') {
            if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.isContentEditable) {
                return;
            }
            e.preventDefault();
        }
    });

    // Disable Right-Click (Context Menu) which allows "See History" on some browsers
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    }, false);

})(window);
</script>
