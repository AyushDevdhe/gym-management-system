<?php
// Import all data in sequence
session_start();
ob_start();

// Display page header
echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Gladiators Gym - Importing All Data</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #121212;
            color: #fff;
            line-height: 1.6;
            padding: 20px;
            max-width: 1000px;
            margin: 0 auto;
        }
        h1, h2, h3 {
            color: #FF8C00;
        }
        .container {
            background-color: #1E1E1E;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .success {
            color: #4CAF50;
            font-weight: bold;
        }
        .error {
            color: #F44336;
            font-weight: bold;
        }
        pre {
            background-color: #2d2d2d;
            padding: 15px;
            border-radius: 5px;
            overflow: auto;
            max-height: 300px;
        }
        a {
            color: #FF8C00;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .btn {
            display: inline-block;
            background-color: #FF8C00;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 10px;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #FFA333;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>Gladiators Gym - Importing All Data</h1>
    <div class='container'>";

// First, manually run the migrate_data.php script
echo "<h2>Step 1: Creating Database Tables</h2>";
echo "<p>Running: migrate_data.php</p>";

// Execute the script using shell_exec for better isolation
$output = shell_exec('C:\\xampp\\php\\php.exe migrate_data.php');

// Display result
if (strpos($output, 'Database Setup Complete') !== false) {
    echo "<p class='success'>✓ Tables created successfully</p>";
} else {
    echo "<p class='error'>✗ Table creation had issues</p>";
}

echo "<details><summary>View detailed output</summary><pre>" . htmlspecialchars($output) . "</pre></details>";
echo "<hr>";

// Function to run a script and capture output
function runScript($scriptName) {
    echo "<h2>Running: $scriptName</h2>";
    
    // Run the script using shell_exec
    $output = shell_exec('C:\\xampp\\php\\php.exe ' . $scriptName);
    
    // Display result
    if (strpos($output, 'Successfully') !== false) {
        echo "<p class='success'>✓ Import completed successfully</p>";
    } else {
        echo "<p class='error'>✗ Import failed or had issues</p>";
    }
    
    echo "<details><summary>View detailed output</summary><pre>" . htmlspecialchars($output) . "</pre></details>";
    echo "<hr>";
}

// Run each import script in sequence
runScript('insert_trainers_data.php');
runScript('insert_members_data.php');
runScript('insert_equipment_data.php');
runScript('insert_schedules_data.php');

// Display completion message and links
echo "<h2>Data Import Complete!</h2>
<p>All data has been imported into the database.</p>

<p><a href='http://localhost/phpmyadmin/index.php?route=/database/structure&db=managemembers' target='_blank' class='btn'>View Database in phpMyAdmin</a></p>

<p><a href='loginPage.html' class='btn'>Go to Login Page</a></p>

<p>Login with these credentials:</p>
<ul>
    <li>Username: <strong>admin</strong></li>
    <li>Password: <strong>admin123</strong></li>
</ul>
</div>
</body>
</html>";
?> 