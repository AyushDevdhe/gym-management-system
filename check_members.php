<?php
// Simple script to check if the members table exists and has data

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'managemembers';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to database successfully\n";

// Check if members table exists
$result = $conn->query("SHOW TABLES LIKE 'members'");
if ($result->num_rows > 0) {
    echo "Members table exists\n";
    
    // Check table structure
    $result = $conn->query("DESCRIBE members");
    echo "Table structure:\n";
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
    
    // Check for data
    $result = $conn->query("SELECT COUNT(*) as count FROM members");
    $row = $result->fetch_assoc();
    echo "Member count: " . $row['count'] . "\n";
    
    if ($row['count'] > 0) {
        $result = $conn->query("SELECT * FROM members LIMIT 5");
        echo "\nSample members:\n";
        while ($row = $result->fetch_assoc()) {
            echo "- ID " . $row['id'] . ": " . $row['firstName'] . " " . $row['lastName'] . " (" . $row['email'] . ")\n";
        }
    }
} else {
    echo "Members table does not exist\n";
}

// Check API endpoint
echo "\nChecking API endpoint...\n";
$api_url = "http://localhost/GYM_MANAGEMENT_SYSTEM/api/members.php";
$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "API response code: " . $http_code . "\n";
if ($response) {
    $data = json_decode($response, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "API returned valid JSON\n";
        echo "Success: " . ($data['success'] ? 'Yes' : 'No') . "\n";
        echo "Message: " . $data['message'] . "\n";
        
        if (isset($data['data']) && is_array($data['data'])) {
            echo "Data count: " . count($data['data']) . "\n";
        }
    } else {
        echo "API did not return valid JSON\n";
        echo "Response: " . substr($response, 0, 200) . "...\n";
    }
} else {
    echo "No response from API\n";
}

$conn->close();
?> 