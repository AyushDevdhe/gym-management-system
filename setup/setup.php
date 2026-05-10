<?php
// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';

// Create initial connection without selecting database
$conn = new mysqli($db_host, $db_user, $db_pass);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to MySQL server successfully.<br>";

// Read SQL file
$sql_file = file_get_contents('database.sql');

// Split into individual queries
$queries = explode(';', $sql_file);

// Execute each query
foreach ($queries as $query) {
    $query = trim($query);
    if (empty($query)) {
        continue;
    }
    
    if ($conn->query($query)) {
        echo "Query executed successfully: " . substr($query, 0, 50) . "...<br>";
    } else {
        echo "Error executing query: " . $conn->error . "<br>";
        echo "Query: " . $query . "<br>";
    }
}

echo "<br>Database setup completed.<br>";

// Check if database exists and tables are created
$conn->select_db('managemembers');

// Check tables
$tables = ['registration', 'staffregistration', 'equipment', 'trainers', 'schedules', 'attendance', 'users'];
$all_tables_exist = true;

foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "Table '$table' exists.<br>";
    } else {
        echo "Table '$table' does not exist!<br>";
        $all_tables_exist = false;
    }
}

if ($all_tables_exist) {
    echo "<br>All tables have been created successfully!";
} else {
    echo "<br>Some tables are missing. Please check the error messages above.";
}

$conn->close();
?> 