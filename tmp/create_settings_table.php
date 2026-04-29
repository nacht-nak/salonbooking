<?php
require_once __DIR__ . '/../includes/config.php';

$sql = "CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

if ($conn->query($sql) === TRUE) {
    echo "Table settings created successfully\n";
    
    // Insert default email settings if they don't exist
    $defaults = [
        'smtp_host' => 'smtp.gmail.com',
        'smtp_port' => '587',
        'smtp_user' => 'johnreyboaquina@gmail.com',
        'smtp_pass' => '',
        'from_email' => 'johnreyboaquina@gmail.com',
        'from_name' => 'Salon Booking System',
        'salon_name' => 'Premium Salon',
        'salon_email' => 'infoabing@salon.com',
        'salon_phone' => '+ 63945-479-1000'
    ];
    
    foreach ($defaults as $key => $value) {
        $stmt = $conn->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
        $stmt->bind_param("ss", $key, $value);
        $stmt->execute();
    }
    echo "Default settings inserted successfully\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}
?>
