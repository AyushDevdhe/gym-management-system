<?php
// Report all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing MySQL Connection...\n";

// Test MySQL connection
try {
    $conn = @new mysqli('localhost', 'root', '');
    if ($conn->connect_error) {
        echo "MySQL Connection Failed: " . $conn->connect_error . "\n";
    } else {
        echo "MySQL Connection Successful!\n";
        
        // Check for database
        $result = $conn->query("SHOW DATABASES LIKE 'managemembers'");
        if ($result->num_rows > 0) {
            echo "Database 'managemembers' exists.\n";
        } else {
            echo "Database 'managemembers' does not exist.\n";
        }
        
        $conn->close();
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Check if MySQL service is running
if (function_exists('exec')) {
    echo "\nChecking MySQL Process:\n";
    exec('tasklist /FI "IMAGENAME eq mysqld.exe"', $output);
    print_r($output);
} else {
    echo "\nexec function is disabled\n";
}
?> 