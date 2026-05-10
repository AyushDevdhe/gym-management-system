<?php
// Include database configuration
require_once 'config.php';

// Sample trainer data
$trainers = [
    [
        'firstName' => 'John',
        'lastName' => 'Smith',
        'gender' => 'Male',
        'specialization' => 'Strength Training',
        'experience' => '8 years',
        'phone' => '555-123-4567',
        'email' => 'john.smith@gladiatorsgym.com',
        'status' => 'Active'
    ],
    [
        'firstName' => 'Emily',
        'lastName' => 'Johnson',
        'gender' => 'Female',
        'specialization' => 'Yoga',
        'experience' => '6 years',
        'phone' => '555-234-5678',
        'email' => 'emily.johnson@gladiatorsgym.com',
        'status' => 'Active'
    ],
    [
        'firstName' => 'Michael',
        'lastName' => 'Williams',
        'gender' => 'Male',
        'specialization' => 'CrossFit',
        'experience' => '7 years',
        'phone' => '555-345-6789',
        'email' => 'michael.williams@gladiatorsgym.com',
        'status' => 'Active'
    ],
    [
        'firstName' => 'Sarah',
        'lastName' => 'Brown',
        'gender' => 'Female',
        'specialization' => 'Pilates',
        'experience' => '5 years',
        'phone' => '555-456-7890',
        'email' => 'sarah.brown@gladiatorsgym.com',
        'status' => 'Active'
    ],
    [
        'firstName' => 'David',
        'lastName' => 'Martinez',
        'gender' => 'Male',
        'specialization' => 'Cardio Training',
        'experience' => '9 years',
        'phone' => '555-567-8901',
        'email' => 'david.martinez@gladiatorsgym.com',
        'status' => 'Active'
    ]
];

// Clear existing data first
$conn->query("TRUNCATE TABLE trainers");

// Insert trainer data
$successCount = 0;
$errorCount = 0;

foreach ($trainers as $trainer) {
    $firstName = $conn->real_escape_string($trainer['firstName']);
    $lastName = $conn->real_escape_string($trainer['lastName']);
    $gender = $conn->real_escape_string($trainer['gender']);
    $specialization = $conn->real_escape_string($trainer['specialization']);
    $experience = $conn->real_escape_string($trainer['experience']);
    $phone = $conn->real_escape_string($trainer['phone']);
    $email = $conn->real_escape_string($trainer['email']);
    $status = $conn->real_escape_string($trainer['status']);
    
    // Insert using the actual column names from the database
    $sql = "INSERT INTO trainers (firstName, lastName, Gender, specialization, experience, phone, email, status) 
            VALUES ('$firstName', '$lastName', '$gender', '$specialization', '$experience', '$phone', '$email', '$status')";
    
    if ($conn->query($sql)) {
        $successCount++;
    } else {
        echo "Error inserting $firstName $lastName: " . $conn->error . "<br>";
        $errorCount++;
    }
}

echo "<h1>Trainer Data Insertion</h1>";
echo "<p>Successfully inserted $successCount trainer records.</p>";
if ($errorCount > 0) {
    echo "<p>Failed to insert $errorCount trainer records.</p>";
}

echo "<h2>Next Steps</h2>";
echo "<ul>";
echo "<li><a href='http://localhost/phpmyadmin/index.php?route=/sql&db=managemembers&table=trainers' target='_blank'>View Trainers Table in phpMyAdmin</a></li>";
echo "<li><a href='insert_equipment_data.php'>Insert Equipment Data</a></li>";
echo "<li><a href='insert_members_data.php'>Insert Members Data</a></li>";
echo "<li><a href='insert_schedules_data.php'>Insert Class Schedules Data</a></li>";
echo "<li><a href='homepage.html'>Return to Homepage</a></li>";
echo "</ul>";

// Close connection
$conn->close();
?> 