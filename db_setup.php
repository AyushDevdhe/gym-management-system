<?php
// Basic check to ensure PHP is working
echo "<h1>Database Connection Setup</h1>";

// Check if XAMPP and MySQL are running
echo "<h2>XAMPP and MySQL Status</h2>";
echo "<ul>";

// Check if MySQL is running
$mysql_running = false;
$connection = @mysqli_connect('localhost', 'root', '');
if ($connection) {
    echo "<li style='color:green;'>✓ MySQL is running</li>";
    $mysql_running = true;
    mysqli_close($connection);
} else {
    echo "<li style='color:red;'>✗ MySQL is not running. Start MySQL in XAMPP Control Panel.</li>";
}

// Check if phpMyAdmin is accessible
echo "<li>phpMyAdmin status: ";
echo "<a href='http://localhost/phpmyadmin/' target='_blank'>Test phpMyAdmin connection</a></li>";

echo "</ul>";

// Database setup
if ($mysql_running) {
    echo "<h2>Database Setup</h2>";
    echo "<p>To set up your database:</p>";
    echo "<ol>";
    echo "<li><a href='migrate_data.php'>Run Database Setup Script</a> - This will create the necessary database and tables.</li>";
    echo "<li>After setup, <a href='loginPage.html'>return to the login page</a> and log in with:</li>";
    echo "<ul>";
    echo "<li>Username: <strong>admin</strong></li>";
    echo "<li>Password: <strong>admin123</strong></li>";
    echo "</ul>";
    echo "</ol>";
}

// phpMyAdmin direct links
echo "<h2>Database Administration</h2>";
echo "<ul>";
echo "<li><a href='http://localhost/phpmyadmin/' target='_blank'>Open phpMyAdmin</a> to manage your database directly</li>";
if ($mysql_running) {
    echo "<li>Direct link to the gym database: <a href='http://localhost/phpmyadmin/index.php?route=/database/structure&db=managemembers' target='_blank'>managemembers database</a></li>";
}
echo "</ul>";

// Troubleshooting
echo "<h2>Troubleshooting</h2>";
echo "<ul>";
echo "<li>If you can't connect to the database, ensure that:</li>";
echo "<ul>";
echo "<li>XAMPP is running (Apache and MySQL services)</li>";
echo "<li>The database name in config.php is set to 'managemembers'</li>";
echo "<li>The MySQL username is set to 'root' and password is empty</li>";
echo "</ul>";
echo "<li>If you encounter errors, check the XAMPP error logs in the XAMPP control panel</li>";
echo "</ul>";

// PHP Info
echo "<h2>PHP Information</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p><a href='phpinfo.php'>View Full PHP Information</a></p>";
?> 