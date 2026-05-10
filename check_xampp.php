<?php
// Check XAMPP Installation and Services
echo "<!DOCTYPE html>
<html>
<head>
    <title>XAMPP Status Check</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #121212;
            color: #e0e0e0;
        }
        h1, h2 {
            color: #FF8C00;
        }
        .container {
            background: rgba(40, 40, 40, 0.7);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            margin-bottom: 20px;
        }
        .status {
            display: flex;
            align-items: center;
            margin: 10px 0;
        }
        .status-icon {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 10px;
        }
        .status-ok {
            background-color: green;
        }
        .status-warning {
            background-color: orange;
        }
        .status-error {
            background-color: red;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            background-color: #FF8C00;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
        .btn:hover {
            background-color: #e67e00;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>XAMPP Status Check</h1>";

// Function to check if a service is running
function isServiceRunning($serviceName) {
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        // Windows check
        $output = [];
        exec("sc query \"$serviceName\" | find \"RUNNING\"", $output);
        return count($output) > 0;
    } else {
        // Linux/Mac check (simplified)
        $output = [];
        exec("ps aux | grep -v grep | grep \"$serviceName\"", $output);
        return count($output) > 0;
    }
}

// Function to display status
function displayStatus($label, $isRunning, $additionalInfo = '') {
    $statusClass = $isRunning ? 'status-ok' : 'status-error';
    $statusText = $isRunning ? 'Running' : 'Not Running';
    
    echo "<div class='status'>
        <div class='status-icon $statusClass'></div>
        <div>
            <strong>$label:</strong> $statusText $additionalInfo
        </div>
    </div>";
}

// Check XAMPP installation
$xamppPath = 'C:\\xampp';
$isXamppInstalled = file_exists($xamppPath);

echo "<h2>XAMPP Installation</h2>";
displayStatus('XAMPP Installation', $isXamppInstalled, 
    $isXamppInstalled ? "Found at $xamppPath" : "Not found at expected location ($xamppPath)");

if ($isXamppInstalled) {
    echo "<h2>XAMPP Services</h2>";
    
    // Check Apache
    $isApacheRunning = isServiceRunning('Apache2.4') || file_exists('C:\\xampp\\apache\\logs\\httpd.pid');
    displayStatus('Apache Web Server', $isApacheRunning);
    
    // Check MySQL
    $isMySQLRunning = isServiceRunning('MySQL') || file_exists('C:\\xampp\\mysql\\data\\mysql.pid');
    displayStatus('MySQL Database Server', $isMySQLRunning);
    
    // Try to connect to MySQL
    $canConnectToMySQL = false;
    $mysqlError = '';
    
    try {
        $conn = new mysqli('localhost', 'root', '');
        if (!$conn->connect_error) {
            $canConnectToMySQL = true;
            $conn->close();
        } else {
            $mysqlError = $conn->connect_error;
        }
    } catch (Exception $e) {
        $mysqlError = $e->getMessage();
    }
    
    displayStatus('MySQL Connection', $canConnectToMySQL, 
        $canConnectToMySQL ? '' : "Error: $mysqlError");
    
    // Check phpMyAdmin
    $phpMyAdminPath = "$xamppPath\\phpMyAdmin";
    $isPhpMyAdminInstalled = file_exists($phpMyAdminPath);
    displayStatus('phpMyAdmin', $isPhpMyAdminInstalled);
    
    // Check PHP version
    echo "<h2>PHP Configuration</h2>";
    displayStatus('PHP Version', true, PHP_VERSION);
    
    // Check PHP modules
    $requiredExtensions = ['mysqli', 'pdo_mysql', 'json'];
    foreach ($requiredExtensions as $ext) {
        displayStatus("PHP Extension: $ext", extension_loaded($ext));
    }
    
    echo "<h2>Database Status</h2>";
    
    // Check if our database exists
    $dbExists = false;
    $dbName = 'managemembers';
    
    if ($canConnectToMySQL) {
        $conn = new mysqli('localhost', 'root', '');
        $result = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$dbName'");
        $dbExists = ($result && $result->num_rows > 0);
        $conn->close();
    }
    
    displayStatus("Database '$dbName'", $dbExists);

    // Next steps
    echo "<h2>Next Steps</h2>";
    
    if (!$isApacheRunning || !$isMySQLRunning) {
        echo "<p>To start XAMPP services:</p>
            <ol>
                <li>Open XAMPP Control Panel (Start Menu → XAMPP → XAMPP Control Panel)</li>
                <li>Click the 'Start' buttons next to Apache and MySQL</li>
                <li>Refresh this page to verify services are running</li>
            </ol>";
    } else if (!$dbExists) {
        echo "<p>Your database needs to be set up:</p>
            <ol>
                <li>Use the database setup script to create the necessary tables</li>
                <li>Add sample data to get started quickly</li>
            </ol>
            <a href='phpmyadmin_sync.php' class='btn'>Set Up Database</a>";
    } else {
        echo "<p>Everything looks good! Your system is properly configured.</p>
            <div>
                <a href='index.html' class='btn'>Go to Homepage</a>
                <a href='phpmyadmin_sync.php' class='btn'>Manage Database</a>
                <a href='http://localhost/phpmyadmin/' target='_blank' class='btn'>Open phpMyAdmin</a>
            </div>";
    }
} else {
    echo "<h2>XAMPP Not Found</h2>
        <p>XAMPP doesn't appear to be installed at the expected location. Please make sure XAMPP is installed correctly.</p>
        <p>You can download XAMPP from <a href='https://www.apachefriends.org/download.html' target='_blank'>the official website</a>.</p>";
}

echo "</div>
</body>
</html>";
?> 