<?php
// Turn on error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Output buffering to capture errors
ob_start();

// Show server and PHP info first
echo "PHP Version: " . phpversion() . "<br>";
echo "Server: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'CLI Mode') . "<br>";
echo "Current Directory: " . getcwd() . "<br>";

// Test MySQL connectivity with improved error handling
echo "<hr><h3>Testing MySQL connectivity:</h3>";

// Function to check MySQL port availability
function isPortOpen($host, $port) {
    $connection = @fsockopen($host, $port, $errno, $errstr, 5);
    if (is_resource($connection)) {
        fclose($connection);
        return true;
    }
    return false;
}

echo "MySQL port (3306) check: " . (isPortOpen('localhost', 3306) ? "Open" : "Closed") . "<br>";

// Test database connection with proper error handling
echo "<br>Testing direct database connection:<br>";
try {
    // Set timeout to avoid long waiting if MySQL is down
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli('localhost', 'root', '');
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    
    echo "Connection to MySQL server: SUCCESS<br>";
    
    // Check if database exists
    $db_name = 'managemembers';
    $result = $conn->query("SHOW DATABASES LIKE '$db_name'");
    echo "Database '$db_name': " . ($result->num_rows > 0 ? "EXISTS" : "MISSING") . "<br>";
    
    // Try to select the database
    if ($result->num_rows > 0) {
        $conn->select_db($db_name);
        echo "Selected database '$db_name': SUCCESS<br>";
        
        // Check if tables exist
        echo "<br>Checking tables:<br>";
        $tables = ['members', 'equipment', 'trainers', 'staff', 'users'];
        foreach ($tables as $table) {
            $result = $conn->query("SHOW TABLES LIKE '$table'");
            echo "- Table '$table': " . ($result->num_rows > 0 ? "Exists" : "Missing") . "<br>";
        }
    }
    
    $conn->close();
} catch (Exception $e) {
    echo "DATABASE ERROR: " . $e->getMessage() . "<br>";
    echo "Error Code: " . $e->getCode() . "<br>";
}

// Check if XAMPP is running properly
echo "<hr><h3>XAMPP Service Check:</h3>";
if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    // Windows check
    exec('tasklist /FI "IMAGENAME eq mysqld.exe" /FO LIST', $mysqlOutput);
    echo "MySQL Service (mysqld.exe): " . (count($mysqlOutput) > 2 ? "RUNNING" : "NOT RUNNING") . "<br>";
    
    exec('tasklist /FI "IMAGENAME eq httpd.exe" /FO LIST', $apacheOutput);
    echo "Apache Service (httpd.exe): " . (count($apacheOutput) > 2 ? "RUNNING" : "NOT RUNNING") . "<br>";
}

// Check PHP extensions
echo "<hr><h3>PHP Extensions:</h3>";
$extensions = ['mysqli', 'pdo', 'pdo_mysql', 'json', 'curl'];
foreach ($extensions as $ext) {
    echo "- Extension '$ext': " . (extension_loaded($ext) ? "Loaded" : "Not loaded") . "<br>";
}

// Check file permissions on key folders
echo "<hr><h3>File Permissions:</h3>";
$paths = [
    'Current directory' => '.',
    'api directory' => './api',
    'Config file' => './config.php'
];

foreach ($paths as $label => $path) {
    if (file_exists($path)) {
        echo "- $label: EXISTS, ";
        echo "Readable: " . (is_readable($path) ? "YES" : "NO") . ", ";
        echo "Writable: " . (is_writable($path) ? "YES" : "NO") . "<br>";
    } else {
        echo "- $label: DOES NOT EXIST<br>";
    }
}

// Check include path
echo "<hr><h3>PHP Include Path:</h3>";
echo get_include_path() . "<br>";

// Display captured output
$output = ob_get_clean();
echo $output;

// Also save output to a file for reference
file_put_contents('error_check_results.txt', strip_tags(str_replace('<br>', "\n", $output)));
echo "<p>Results also saved to error_check_results.txt</p>";
?> 