<?php
// Include database configuration
require_once 'config.php';

// Test member data
$member = [
    'firstName' => 'John',
    'lastName' => 'Doe',
    'fullName' => 'John Doe',
    'gender' => 'Male',
    'email' => 'john.doe@example.com',
    'address' => '123 Main St, Anytown',
    'phone' => '555-123-4567',
    'status' => 'Active',
    'membershipType' => 'Standard',
    'membershipDuration' => 3,
    'totalAmount' => 150.00,
    'joinDate' => date('Y-m-d'),
    'nextBillingDate' => date('Y-m-d', strtotime('+2 months')),
    'expiryDate' => date('Y-m-d', strtotime('+3 months'))
];

// Create SQL statement
$fields = implode(', ', array_keys($member));
$placeholders = implode(', ', array_fill(0, count($member), '?'));

$sql = "INSERT INTO members ($fields) VALUES ($placeholders)";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

// Bind parameters
$types = str_repeat('s', count($member));
$stmt->bind_param($types, ...array_values($member));

// Execute statement
if ($stmt->execute()) {
    echo "Test member added successfully with ID: " . $stmt->insert_id;
} else {
    echo "Error adding test member: " . $stmt->error;
}

$stmt->close();
$conn->close();
?> 