<?php
// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'managemembers';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to database successfully\n";

// Create database if it doesn't exist
$conn->query("CREATE DATABASE IF NOT EXISTS $db_name");
$conn->select_db($db_name);

// Create members table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS members (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(50) NOT NULL,
    lastName VARCHAR(50) NOT NULL,
    fullName VARCHAR(100) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    status VARCHAR(20) NOT NULL DEFAULT 'Active',
    membershipType VARCHAR(20) NOT NULL,
    membershipDuration INT(11) DEFAULT 1,
    totalAmount DECIMAL(10,2) DEFAULT 0.00,
    joinDate DATE NOT NULL,
    nextBillingDate DATE,
    expiryDate DATE,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql)) {
    echo "Members table created or already exists\n";
} else {
    die("Error creating table: " . $conn->error);
}

// Test member data
$members = [
    [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'fullName' => 'John Doe',
        'gender' => 'Male',
        'email' => 'john@example.com',
        'address' => '123 Main St, Anytown',
        'phone' => '555-123-4567',
        'status' => 'Active',
        'membershipType' => 'Standard',
        'membershipDuration' => 3,
        'totalAmount' => 150.00,
        'joinDate' => date('Y-m-d'),
        'nextBillingDate' => date('Y-m-d', strtotime('+2 months')),
        'expiryDate' => date('Y-m-d', strtotime('+3 months'))
    ],
    [
        'firstName' => 'Jane',
        'lastName' => 'Smith',
        'fullName' => 'Jane Smith',
        'gender' => 'Female',
        'email' => 'jane@example.com',
        'address' => '456 Oak Ave, Sometown',
        'phone' => '555-987-6543',
        'status' => 'Active',
        'membershipType' => 'Premium',
        'membershipDuration' => 6,
        'totalAmount' => 480.00,
        'joinDate' => date('Y-m-d', strtotime('-1 month')),
        'nextBillingDate' => date('Y-m-d', strtotime('+4 months')),
        'expiryDate' => date('Y-m-d', strtotime('+5 months'))
    ],
    [
        'firstName' => 'Robert',
        'lastName' => 'Johnson',
        'fullName' => 'Robert Johnson',
        'gender' => 'Male',
        'email' => 'robert@example.com',
        'address' => '789 Pine Blvd, Othertown',
        'phone' => '555-456-7890',
        'status' => 'Inactive',
        'membershipType' => 'Basic',
        'membershipDuration' => 1,
        'totalAmount' => 30.00,
        'joinDate' => date('Y-m-d', strtotime('-2 months')),
        'nextBillingDate' => date('Y-m-d', strtotime('-1 month')),
        'expiryDate' => date('Y-m-d', strtotime('-1 week'))
    ]
];

// Insert members
$count = 0;
foreach ($members as $member) {
    // Generate fields string and placeholders
    $fields = implode(', ', array_keys($member));
    $placeholders = implode(', ', array_fill(0, count($member), '?'));
    
    $sql = "INSERT INTO members ($fields) VALUES ($placeholders)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        echo "Error preparing statement: " . $conn->error . "\n";
        continue;
    }
    
    // Create dynamic parameter binding
    $types = str_repeat('s', count($member));
    $stmt->bind_param($types, ...array_values($member));
    
    if ($stmt->execute()) {
        $count++;
        echo "Added member: " . $member['firstName'] . " " . $member['lastName'] . "\n";
    } else {
        echo "Error adding member: " . $stmt->error . "\n";
    }
    
    $stmt->close();
}

echo "\nAdded $count members to the database\n";

// Check if we can retrieve the members
$result = $conn->query("SELECT * FROM members");
if ($result->num_rows > 0) {
    echo "\nMembers in database:\n";
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['firstName'] . " " . $row['lastName'] . " (" . $row['email'] . ")\n";
    }
}

// Close connection
$conn->close();

// Generate HTML link to view in browser
echo "\n";
echo "=======================================================\n";
echo "Database setup complete. Test your page here:\n";
echo "http://localhost/GYM_MANAGEMENT_SYSTEM/manageMembers.html\n";
echo "=======================================================\n";
?> 