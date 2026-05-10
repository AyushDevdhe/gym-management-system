<?php
// Include database configuration
require_once 'config.php';

// Sample member data
$members = [
    [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'fullName' => 'John Doe',
        'gender' => 'Male',
        'email' => 'john.doe@example.com',
        'address' => '123 Main St, City',
        'phone' => '555-123-4567',
        'status' => 'Active',
        'membershipType' => 'Premium',
        'membershipDuration' => 12,
        'totalAmount' => 960.00,
        'joinDate' => '2023-01-15',
        'nextBillingDate' => '2023-12-15',
        'expiryDate' => '2024-01-15'
    ],
    [
        'firstName' => 'Jane',
        'lastName' => 'Smith',
        'fullName' => 'Jane Smith',
        'gender' => 'Female',
        'email' => 'jane.smith@example.com',
        'address' => '456 Oak Ave, Town',
        'phone' => '555-987-6543',
        'status' => 'Active',
        'membershipType' => 'Standard',
        'membershipDuration' => 6,
        'totalAmount' => 300.00,
        'joinDate' => '2023-03-10',
        'nextBillingDate' => '2023-08-10',
        'expiryDate' => '2023-09-10'
    ],
    [
        'firstName' => 'Michael',
        'lastName' => 'Johnson',
        'fullName' => 'Michael Johnson',
        'gender' => 'Male',
        'email' => 'michael.j@example.com',
        'address' => '789 Pine Rd, Village',
        'phone' => '555-246-8102',
        'status' => 'Inactive',
        'membershipType' => 'Basic',
        'membershipDuration' => 3,
        'totalAmount' => 90.00,
        'joinDate' => '2023-02-05',
        'nextBillingDate' => '2023-04-05',
        'expiryDate' => '2023-05-05'
    ],
    [
        'firstName' => 'Sarah',
        'lastName' => 'Williams',
        'fullName' => 'Sarah Williams',
        'gender' => 'Female',
        'email' => 'sarah.w@example.com',
        'address' => '101 Elm St, City',
        'phone' => '555-369-1470',
        'status' => 'Active',
        'membershipType' => 'Premium',
        'membershipDuration' => 12,
        'totalAmount' => 960.00,
        'joinDate' => '2023-04-20',
        'nextBillingDate' => '2024-03-20',
        'expiryDate' => '2024-04-20'
    ],
    [
        'firstName' => 'David',
        'lastName' => 'Brown',
        'fullName' => 'David Brown',
        'gender' => 'Male',
        'email' => 'david.b@example.com',
        'address' => '202 Cedar Ave, Town',
        'phone' => '555-753-9510',
        'status' => 'Active',
        'membershipType' => 'Standard',
        'membershipDuration' => 6,
        'totalAmount' => 300.00,
        'joinDate' => '2023-05-12',
        'nextBillingDate' => '2023-10-12',
        'expiryDate' => '2023-11-12'
    ]
];

// Clear existing data from members table
$conn->query("TRUNCATE TABLE members");

// Insert sample members
foreach ($members as $member) {
    $fields = array_keys($member);
    $values = array_values($member);
    $placeholders = array_fill(0, count($fields), '?');
    
    $sql = "INSERT INTO members (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        die('Error preparing statement: ' . $conn->error);
    }
    
    // Create dynamic parameter binding
    $types = str_repeat('s', count($values));
    $stmt->bind_param($types, ...$values);
    
    if (!$stmt->execute()) {
        die('Error executing statement: ' . $stmt->error);
    }
    
    $stmt->close();
}

// Provide feedback
echo "Sample member data inserted successfully!";
echo "<p><a href='manageMembers.html'>Go to Members Dashboard</a></p>";

// Close connection
$conn->close();
?> 