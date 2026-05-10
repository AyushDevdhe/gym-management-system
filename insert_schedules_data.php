<?php
// Include database configuration
require_once 'config.php';

// Get trainers from database to use for schedules
$trainers = [];

// Try with firstName and lastName instead of fullName
$result = $conn->query("SELECT CONCAT(firstName, ' ', lastName) AS trainer, specialization FROM trainers WHERE status = 'Active'");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $trainers[] = $row;
    }
}

// If no trainers found, use some defaults
if (empty($trainers)) {
    $trainers = [
        ['trainer' => 'John Smith', 'specialization' => 'Strength Training'],
        ['trainer' => 'Emily Johnson', 'specialization' => 'Yoga'],
        ['trainer' => 'Michael Williams', 'specialization' => 'CrossFit'],
        ['trainer' => 'Sarah Brown', 'specialization' => 'Pilates'],
        ['trainer' => 'David Martinez', 'specialization' => 'Cardio Training']
    ];
}

// Map of specializations to class names
$classTypes = [
    'Strength Training' => 'Power Hour',
    'Yoga' => 'Morning Flow Yoga',
    'CrossFit' => 'CrossFit Challenge',
    'Pilates' => 'Core Pilates',
    'Cardio Training' => 'Cardio Blast',
    'HIIT' => 'HIIT Express',
    'Weight Loss' => 'Fat Burner',
    'Nutrition' => 'Nutrition Workshop'
];

// Room options
$rooms = ['Studio A', 'Studio B', 'Main Gym', 'Yoga Room', 'Spin Room'];

// Clear existing data first
$conn->query("TRUNCATE TABLE schedules");

// Generate class schedules for the next 7 days
$schedules = [];
$numAdded = 0;
$successCount = 0;
$errorCount = 0;

// Create dates for the next 7 days
for ($day = 0; $day < 7; $day++) {
    $date = date('Y-m-d', strtotime("+$day days"));
    
    // Add 3-4 classes each day
    $numClasses = rand(3, 4);
    
    // Time slots
    $timeSlots = [
        ['start' => '06:00:00', 'end' => '07:00:00'],
        ['start' => '09:00:00', 'end' => '10:00:00'],
        ['start' => '12:00:00', 'end' => '13:00:00'],
        ['start' => '17:00:00', 'end' => '18:00:00'],
        ['start' => '19:00:00', 'end' => '20:00:00']
    ];
    
    // Shuffle time slots and take only the number we need
    shuffle($timeSlots);
    $timeSlots = array_slice($timeSlots, 0, $numClasses);
    
    foreach ($timeSlots as $timeSlot) {
        // Randomly select a trainer
        $trainerIndex = array_rand($trainers);
        $trainer = $trainers[$trainerIndex];
        
        // Get class name based on specialization or use a default
        $className = isset($classTypes[$trainer['specialization']]) 
            ? $classTypes[$trainer['specialization']] 
            : $trainer['specialization'] . ' Class';
        
        // Random capacity between 10-25
        $capacity = rand(10, 25);
        
        // Random fee between $10-$30
        $fee = rand(10, 30);
        
        // Description
        $description = $trainer['specialization'] . ' class with ' . $trainer['trainer'];
        
        $sql = "INSERT INTO schedules (className, trainer, date, startTime, endTime, capacity, fee, description) 
                VALUES (
                    '" . $conn->real_escape_string($className) . "', 
                    '" . $conn->real_escape_string($trainer['trainer']) . "', 
                    '" . $date . "', 
                    '" . $timeSlot['start'] . "', 
                    '" . $timeSlot['end'] . "', 
                    " . $capacity . ", 
                    " . $fee . ", 
                    '" . $conn->real_escape_string($description) . "'
                )";
        
        if ($conn->query($sql)) {
            $successCount++;
        } else {
            echo "Error inserting class $className on $date: " . $conn->error . "<br>";
            $errorCount++;
        }
    }
}

echo "<h1>Class Schedules Data Insertion</h1>";
echo "<p>Successfully inserted $successCount class schedules.</p>";
if ($errorCount > 0) {
    echo "<p>Failed to insert $errorCount class schedules.</p>";
}

echo "<h2>Next Steps</h2>";
echo "<ul>";
echo "<li><a href='http://localhost/phpmyadmin/index.php?route=/sql&db=managemembers&table=schedules' target='_blank'>View Schedules Table in phpMyAdmin</a></li>";
echo "<li><a href='insert_equipment_data.php'>Insert Equipment Data</a></li>";
echo "<li><a href='insert_members_data.php'>Insert Members Data</a></li>";
echo "<li><a href='insert_trainers_data.php'>Insert Trainers Data</a></li>";
echo "<li><a href='homepage.html'>Return to Homepage</a></li>";
echo "</ul>";

// Close connection
$conn->close();
?> 