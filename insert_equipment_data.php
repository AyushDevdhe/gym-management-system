<?php
// Include database configuration
require_once 'config.php';

// Sample equipment data
$equipment = [
    [
        'name' => 'Treadmill',
        'type' => 'Cardio',
        'quantity' => 10,
        'price' => 1500.00,
        'totalValue' => 15000.00,
        'condition' => 'Excellent',
        'purchaseDate' => date('Y-m-d', strtotime('-1 year')),
        'maintenanceDate' => date('Y-m-d', strtotime('+3 months'))
    ],
    [
        'name' => 'Elliptical Machine',
        'type' => 'Cardio',
        'quantity' => 6,
        'price' => 1200.00,
        'totalValue' => 7200.00,
        'condition' => 'Excellent',
        'purchaseDate' => date('Y-m-d', strtotime('-10 months')),
        'maintenanceDate' => date('Y-m-d', strtotime('+2 months'))
    ],
    [
        'name' => 'Exercise Bike',
        'type' => 'Cardio',
        'quantity' => 8,
        'price' => 800.00,
        'totalValue' => 6400.00,
        'condition' => 'Good',
        'purchaseDate' => date('Y-m-d', strtotime('-8 months')),
        'maintenanceDate' => date('Y-m-d', strtotime('+1 month'))
    ],
    [
        'name' => 'Bench Press',
        'type' => 'Strength',
        'quantity' => 5,
        'price' => 400.00,
        'totalValue' => 2000.00,
        'condition' => 'Excellent',
        'purchaseDate' => date('Y-m-d', strtotime('-5 months')),
        'maintenanceDate' => date('Y-m-d', strtotime('+6 months'))
    ],
    [
        'name' => 'Squat Rack',
        'type' => 'Strength',
        'quantity' => 4,
        'price' => 550.00,
        'totalValue' => 2200.00,
        'condition' => 'Excellent',
        'purchaseDate' => date('Y-m-d', strtotime('-2 months')),
        'maintenanceDate' => date('Y-m-d', strtotime('+8 months'))
    ],
    [
        'name' => 'Dumbbell Set (5-50 lbs)',
        'type' => 'Strength',
        'quantity' => 10,
        'price' => 1500.00,
        'totalValue' => 15000.00,
        'condition' => 'Excellent',
        'purchaseDate' => date('Y-m-d', strtotime('-18 months')),
        'maintenanceDate' => date('Y-m-d', strtotime('+10 months'))
    ],
    [
        'name' => 'Yoga Mat',
        'type' => 'Flexibility',
        'quantity' => 30,
        'price' => 25.00,
        'totalValue' => 750.00,
        'condition' => 'Good',
        'purchaseDate' => date('Y-m-d', strtotime('-3 months')),
        'maintenanceDate' => date('Y-m-d', strtotime('+12 months'))
    ],
    [
        'name' => 'Battle Ropes',
        'type' => 'Accessory',
        'quantity' => 3,
        'price' => 85.00,
        'totalValue' => 255.00,
        'condition' => 'Excellent',
        'purchaseDate' => date('Y-m-d', strtotime('-6 months')),
        'maintenanceDate' => date('Y-m-d', strtotime('+9 months'))
    ]
];

// Clear existing data first
$conn->query("TRUNCATE TABLE equipment");

// Insert equipment data
$successCount = 0;
$errorCount = 0;

foreach ($equipment as $item) {
    $name = $conn->real_escape_string($item['name']);
    $type = $conn->real_escape_string($item['type']);
    $quantity = (int)$item['quantity'];
    $price = (float)$item['price'];
    $totalValue = (float)$item['totalValue'];
    $condition = $conn->real_escape_string($item['condition']);
    $purchaseDate = $conn->real_escape_string($item['purchaseDate']);
    $maintenanceDate = $conn->real_escape_string($item['maintenanceDate']);
    
    $sql = "INSERT INTO equipment (name, type, quantity, price, totalValue, `condition`, purchaseDate, maintenanceDate) 
            VALUES ('$name', '$type', $quantity, $price, $totalValue, '$condition', '$purchaseDate', '$maintenanceDate')";
    
    if ($conn->query($sql)) {
        $successCount++;
    } else {
        echo "Error inserting $name: " . $conn->error . "<br>";
        $errorCount++;
    }
}

echo "<h1>Equipment Data Insertion</h1>";
echo "<p>Successfully inserted $successCount equipment items.</p>";
if ($errorCount > 0) {
    echo "<p>Failed to insert $errorCount equipment items.</p>";
}

echo "<h2>Next Steps</h2>";
echo "<ul>";
echo "<li><a href='http://localhost/phpmyadmin/index.php?route=/sql&db=managemembers&table=equipment' target='_blank'>View Equipment Table in phpMyAdmin</a></li>";
echo "<li><a href='homepage.html'>Return to Homepage</a></li>";
echo "</ul>";

// Close connection
$conn->close();
?> 