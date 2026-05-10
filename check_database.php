<?php
// Include database configuration
require_once 'config.php';

// Start output capture
ob_start();

// Function to show table schema
function getTableSchema($conn, $tableName) {
    $result = $conn->query("DESCRIBE $tableName");
    
    if (!$result) {
        return "Error getting schema for $tableName: " . $conn->error;
    }
    
    $schema = [];
    while ($row = $result->fetch_assoc()) {
        $schema[] = $row;
    }
    
    return $schema;
}

// Check database connection
echo "Database connection: " . ($conn->connect_errno ? "Failed: " . $conn->connect_error : "Successful") . "\n";

// Get database name
echo "Database name: " . $db_name . "\n\n";

// Check if members table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'members'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    $membersSchema = getTableSchema($conn, 'members');
    
    echo "Members Table Schema:\n";
    print_r($membersSchema);
    echo "\n";
    
    // Get member count
    $countResult = $conn->query("SELECT COUNT(*) as count FROM members");
    if ($countResult) {
        $countRow = $countResult->fetch_assoc();
        echo "Total members: " . $countRow['count'] . "\n\n";
        
        // List a few members if they exist
        if ($countRow['count'] > 0) {
            $members = $conn->query("SELECT * FROM members LIMIT 5");
            echo "Sample Members:\n";
            while ($member = $members->fetch_assoc()) {
                print_r($member);
            }
            echo "\n";
        }
    } else {
        echo "Error getting member count: " . $conn->error . "\n";
    }
} else {
    echo "Members table does not exist.\n";
    echo "Error: " . $conn->error . "\n";
}

// Close connection
$conn->close();

// Get output
$output = ob_get_clean();

// Save to file
file_put_contents("database_check.txt", $output);

// Also echo for immediate viewing
echo $output;

echo "\nCheck completed. Results saved to database_check.txt";
?> 