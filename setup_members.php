<?php
// Include database configuration - without the headers
require_once 'config.php';

// Start output capture
ob_start();

echo "Starting member table setup...\n";

// 1. Drop existing members table if it exists
$sql = "DROP TABLE IF EXISTS members";
if ($conn->query($sql)) {
    echo "✓ Dropped existing members table\n";
} else {
    echo "✗ Error dropping members table: " . $conn->error . "\n";
    exit;
}

// 2. Create a new members table with correct schema
$sql = "CREATE TABLE members (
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
    echo "✓ Created new members table with updated schema\n";
} else {
    echo "✗ Error creating members table: " . $conn->error . "\n";
    exit;
}

// 3. Insert sample data
$members = [
    [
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
    ],
    [
        'firstName' => 'Jane',
        'lastName' => 'Smith',
        'fullName' => 'Jane Smith',
        'gender' => 'Female',
        'email' => 'jane.smith@example.com',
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
        'email' => 'robert.j@example.com',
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

$successCount = 0;
foreach ($members as $index => $member) {
    // Create SQL statement
    $fields = implode(', ', array_keys($member));
    $placeholders = implode(', ', array_fill(0, count($member), '?'));
    
    $sql = "INSERT INTO members ($fields) VALUES ($placeholders)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        echo "✗ Error preparing statement for member " . ($index + 1) . ": " . $conn->error . "\n";
        continue;
    }
    
    // Bind parameters
    $types = str_repeat('s', count($member));
    $stmt->bind_param($types, ...array_values($member));
    
    // Execute statement
    if ($stmt->execute()) {
        $successCount++;
        echo "✓ Added member " . ($index + 1) . " with ID: " . $stmt->insert_id . "\n";
    } else {
        echo "✗ Error adding member " . ($index + 1) . ": " . $stmt->error . "\n";
    }
    
    $stmt->close();
}

echo "\nAdded $successCount of " . count($members) . " test members.\n";

// 4. Verify the table structure
echo "\nVerifying table structure:\n";
$result = $conn->query("DESCRIBE members");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . " - " . $row['Null'] . " - " . $row['Default'] . "\n";
    }
} else {
    echo "Error getting table structure\n";
}

// 5. Test API endpoint directly
echo "\nTesting API endpoint...\n";
$apiUrl = "http://localhost/GYM_MANAGEMENT_SYSTEM/api/members.php";
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "API Response (HTTP $httpCode):\n";
if ($response) {
    echo json_encode(json_decode($response), JSON_PRETTY_PRINT) . "\n";
} else {
    echo "No response or error connecting to API\n";
}

// Close connection
$conn->close();

// Get output
$output = ob_get_clean();

// Save to file
file_put_contents("setup_results.txt", $output);

// Also output
echo $output;
echo "\nSetup completed. Results saved to setup_results.txt";
?> 