<?php
require_once 'includes/config.php';

$services = [
    // Rebond w/ Brazilian
    ['name' => 'Rebond w/ Brazilian (Long Hair)', 'description' => 'Complete rebonding with Brazilian treatment for long hair.', 'duration' => 180, 'price' => 1499, 'category' => 'Hair'],
    ['name' => 'Rebond w/ Brazilian (Short Hair)', 'description' => 'Complete rebonding with Brazilian treatment for shoulder level hair.', 'duration' => 120, 'price' => 999, 'category' => 'Hair'],
    ['name' => 'Semi Rebond', 'description' => 'Semi rebonding treatment for natural straight look.', 'duration' => 120, 'price' => 699, 'category' => 'Hair'],
    ['name' => 'Hair Reborn', 'description' => 'Deep restoration and rebirth treatment for damaged hair.', 'duration' => 90, 'price' => 699, 'category' => 'Hair'],

    // Hair Dye
    ['name' => 'Hair Color (Plain)', 'description' => 'Single process hair coloring.', 'duration' => 60, 'price' => 500, 'category' => 'Hair'],
    ['name' => 'Hair Color with Balayage', 'description' => 'Premium hair color combined with balayage technique.', 'duration' => 150, 'price' => 1499, 'category' => 'Hair'],
    ['name' => 'Balayage', 'description' => 'Hand-painted hair highlights for a natural look.', 'duration' => 120, 'price' => 799, 'category' => 'Hair'],
    ['name' => 'Hair Highlights', 'description' => 'Classic hair highlighting service.', 'duration' => 90, 'price' => 499, 'category' => 'Hair'],

    // Hair Treatment
    ['name' => 'Brazilian Blowout', 'description' => 'Smooth and frizz-free hair treatment.', 'duration' => 90, 'price' => 499, 'category' => 'Hair'],
    ['name' => 'Cellodax Treatment', 'description' => 'Specialized hair treatment for extra shine and strength.', 'duration' => 60, 'price' => 499, 'category' => 'Hair'],
    ['name' => 'Aroma Treatment', 'description' => 'Relaxing aromatic hair and scalp treatment.', 'duration' => 60, 'price' => 499, 'category' => 'Hair'],
    ['name' => 'Hair Spa', 'description' => 'Rejuvenating hair spa and massage.', 'duration' => 60, 'price' => 499, 'category' => 'Hair'],
    ['name' => 'Hair Mask', 'description' => 'Deep conditioning hair mask treatment.', 'duration' => 45, 'price' => 499, 'category' => 'Hair'],
    ['name' => 'Hot Oil', 'description' => 'Classic hot oil treatment for hair health.', 'duration' => 45, 'price' => 499, 'category' => 'Hair'],

    // Hair Cut
    ['name' => 'Hair Cut Style', 'description' => 'Professional hair styling and cutting.', 'duration' => 30, 'price' => 150, 'category' => 'Hair'],
    ['name' => 'Senior Hair Cut', 'description' => 'Discounted hair cut for senior citizens.', 'duration' => 30, 'price' => 70, 'category' => 'Hair'],

    // Misc
    ['name' => 'Hair and Makeup', 'description' => 'Full face makeup and hair styling for events.', 'duration' => 90, 'price' => 500, 'category' => 'Makeup'],
    ['name' => 'Lash Extension', 'description' => 'Semi-permanent eyelash extensions.', 'duration' => 60, 'price' => 300, 'category' => 'Extensions'],
    ['name' => 'Manicure', 'description' => 'Clean and polish for fingernails.', 'duration' => 30, 'price' => 100, 'category' => 'Nails'],
    ['name' => 'Pedicure', 'description' => 'Clean and polish for toenails.', 'duration' => 45, 'price' => 100, 'category' => 'Nails'],
];

$count = 0;
foreach ($services as $s) {
    $name = $conn->real_escape_string($s['name']);
    $desc = $conn->real_escape_string($s['description']);
    $dur = (int)$s['duration'];
    $price = (float)$s['price'];
    $cat = $conn->real_escape_string($s['category']);
    
    // Check if already exists to avoid exact duplicates
    $check = $conn->query("SELECT service_id FROM services WHERE name = '$name'");
    if ($check->num_rows == 0) {
        $sql = "INSERT INTO services (name, description, duration, price, category, is_active) 
                VALUES ('$name', '$desc', $dur, $price, '$cat', 1)";
        if ($conn->query($sql)) {
            $count++;
        } else {
            echo "Error inserting $name: " . $conn->error . "\n";
        }
    } else {
        echo "Service '$name' already exists. Skipping.\n";
    }
}

echo "\nSuccessfully inserted $count new services.\n";
?>
