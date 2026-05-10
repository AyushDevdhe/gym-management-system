<?php
// Start output buffering
ob_start();

// Header
echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Gym Management System Setup</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            line-height: 1.6;
            color: #333;
        }
        h1 {
            color: #FF8C00;
            text-align: center;
        }
        .section {
            background: #f8f8f8;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        button {
            background: #FF8C00;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin: 5px;
        }
        button:hover {
            background: #E67A00;
        }
        pre {
            background: #333;
            color: #f8f8f8;
            padding: 15px;
            border-radius: 4px;
            overflow-x: auto;
            max-height: 300px;
            overflow-y: auto;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
            font-weight: bold;
        }
        .link {
            display: inline-block;
            margin: 10px 0;
            background: #555;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
        }
        .link:hover {
            background: #333;
        }
    </style>
</head>
<body>
    <h1>Gym Management System Setup</h1>
";

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'managemembers';

// Check if action was requested
$action = isset($_GET['action']) ? $_GET['action'] : '';
$output = '';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass);

// Check connection
if ($conn->connect_error) {
    $output .= "<div class='section error'>Connection failed: " . $conn->connect_error . "</div>";
} else {
    $output .= "<div class='section success'>Connected to database server successfully</div>";

    // Process actions
    switch ($action) {
        case 'create_database':
            // Create database
            $sql = "CREATE DATABASE IF NOT EXISTS $db_name";
            if ($conn->query($sql)) {
                $output .= "<div class='section success'>Database '$db_name' created or already exists</div>";
            } else {
                $output .= "<div class='section error'>Error creating database: " . $conn->error . "</div>";
            }
            break;
            
        case 'create_table':
            // Select database
            $conn->select_db($db_name);
            
            // Create members table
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
                $output .= "<div class='section success'>Members table created or already exists</div>";
            } else {
                $output .= "<div class='section error'>Error creating table: " . $conn->error . "</div>";
            }
            break;
            
        case 'add_members':
            // Select database
            $conn->select_db($db_name);
            
            // Check if table exists
            $result = $conn->query("SHOW TABLES LIKE 'members'");
            if ($result->num_rows == 0) {
                $output .= "<div class='section error'>Members table does not exist. Please create it first.</div>";
                break;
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
            $membersOutput = "<div class='section'><h2>Adding members:</h2><ul>";
            
            foreach ($members as $member) {
                // Generate fields string and placeholders
                $fields = implode(', ', array_keys($member));
                $placeholders = implode(', ', array_fill(0, count($member), '?'));
                
                $sql = "INSERT INTO members ($fields) VALUES ($placeholders)";
                $stmt = $conn->prepare($sql);
                
                if (!$stmt) {
                    $membersOutput .= "<li class='error'>Error preparing statement: " . $conn->error . "</li>";
                    continue;
                }
                
                // Create dynamic parameter binding
                $types = str_repeat('s', count($member));
                $stmt->bind_param($types, ...array_values($member));
                
                if ($stmt->execute()) {
                    $count++;
                    $membersOutput .= "<li class='success'>Added member: " . $member['firstName'] . " " . $member['lastName'] . "</li>";
                } else {
                    $membersOutput .= "<li class='error'>Error adding member: " . $stmt->error . "</li>";
                }
                
                $stmt->close();
            }
            
            $membersOutput .= "</ul><p>Added $count members to the database</p></div>";
            $output .= $membersOutput;
            break;
            
        case 'check_data':
            // Select database
            $conn->select_db($db_name);
            
            // Check if table exists
            $result = $conn->query("SHOW TABLES LIKE 'members'");
            if ($result->num_rows == 0) {
                $output .= "<div class='section error'>Members table does not exist</div>";
                break;
            }
            
            // Check table structure
            $result = $conn->query("DESCRIBE members");
            $tableOutput = "<div class='section'><h2>Table Structure:</h2><ul>";
            
            while ($row = $result->fetch_assoc()) {
                $tableOutput .= "<li>" . $row['Field'] . " (" . $row['Type'] . ")</li>";
            }
            
            $tableOutput .= "</ul>";
            
            // Check for data
            $result = $conn->query("SELECT COUNT(*) as count FROM members");
            $row = $result->fetch_assoc();
            $count = $row['count'];
            
            $tableOutput .= "<h2>Member Count: $count</h2>";
            
            if ($count > 0) {
                $result = $conn->query("SELECT * FROM members LIMIT 5");
                $tableOutput .= "<h2>Sample Members:</h2><pre>";
                
                while ($row = $result->fetch_assoc()) {
                    $tableOutput .= print_r($row, true);
                }
                
                $tableOutput .= "</pre>";
            }
            
            $output .= $tableOutput . "</div>";
            break;
            
        case 'test_api':
            // Check API endpoint
            $api_url = "http://localhost/GYM_MANAGEMENT_SYSTEM/api/members.php";
            $ch = curl_init($api_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            $apiOutput = "<div class='section'><h2>API Test Result:</h2>";
            $apiOutput .= "<p>API response code: " . $http_code . "</p>";
            
            if ($response) {
                $data = json_decode($response, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $apiOutput .= "<p class='success'>API returned valid JSON</p>";
                    $apiOutput .= "<p>Success: " . ($data['success'] ? 'Yes' : 'No') . "</p>";
                    $apiOutput .= "<p>Message: " . $data['message'] . "</p>";
                    
                    if (isset($data['data']) && is_array($data['data'])) {
                        $apiOutput .= "<p>Data count: " . count($data['data']) . "</p>";
                    }
                    
                    $apiOutput .= "<h3>Raw Response:</h3><pre>" . json_encode($data, JSON_PRETTY_PRINT) . "</pre>";
                } else {
                    $apiOutput .= "<p class='error'>API did not return valid JSON</p>";
                    $apiOutput .= "<p>Response: " . htmlspecialchars(substr($response, 0, 500)) . "...</p>";
                }
            } else {
                $apiOutput .= "<p class='error'>No response from API</p>";
            }
            
            $output .= $apiOutput . "</div>";
            break;
    }
}

// Close connection
$conn->close();

// Display action buttons
echo "
<div class='section'>
    <h2>Setup Actions:</h2>
    <form method='get'>
        <button type='submit' name='action' value='create_database'>1. Create Database</button>
        <button type='submit' name='action' value='create_table'>2. Create Members Table</button>
        <button type='submit' name='action' value='add_members'>3. Add Test Members</button>
        <button type='submit' name='action' value='check_data'>4. Check Database Data</button>
        <button type='submit' name='action' value='test_api'>5. Test API Endpoint</button>
    </form>
</div>";

// Display output
echo $output;

// Display links
echo "
<div class='section'>
    <h2>Links:</h2>
    <a href='manageMembers.html' target='_blank' class='link'>Open Member Management Page</a>
    <a href='test_api.html' target='_blank' class='link'>Open API Test Page</a>
    <a href='api/members.php' target='_blank' class='link'>View API Response Directly</a>
</div>
";

// Footer
echo "
</body>
</html>";

// End output buffering and send to browser
ob_end_flush();
?> 