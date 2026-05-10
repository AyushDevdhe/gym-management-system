<?php
// Include database configuration
require_once 'config.php';

// Check MySQL connection
$isConnected = ($conn && !$conn->connect_error);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gladiators Gym - Database Setup</title>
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
        .setup-container {
            background-color: #1E1E1E;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .step {
            margin-bottom: 10px;
            padding: 15px;
            background-color: #2d2d2d;
            border-radius: 5px;
        }
        .step h3 {
            margin-top: 0;
        }
        a {
            color: #FF8C00;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .completed {
            color: #4CAF50;
            font-weight: bold;
        }
        .pending {
            color: #FFC107;
            font-weight: bold;
        }
        .error {
            color: #F44336;
            font-weight: bold;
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
        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
        }
        .status-success {
            background-color: #4CAF50;
        }
        .status-warning {
            background-color: #FFC107;
        }
        .status-error {
            background-color: #F44336;
        }
    </style>
</head>
<body>
    <h1>Gladiators Gym - Database Setup</h1>
    
    <div class="setup-container">
        <h2>Database Connection Status</h2>
        <?php if ($isConnected): ?>
            <p><span class="status-indicator status-success"></span> <span class="completed">Connected to MySQL database</span></p>
            <p>Database name: <strong><?php echo $db_name; ?></strong></p>
        <?php else: ?>
            <p><span class="status-indicator status-error"></span> <span class="error">Not connected to MySQL database</span></p>
            <p>Please check your XAMPP installation and ensure MySQL is running.</p>
        <?php endif; ?>
    </div>
    
    <?php if ($isConnected): ?>
    <div class="setup-container">
        <h2>Database Setup Steps</h2>
        
        <div class="step">
            <h3>Step 1: Create Tables</h3>
            <p>Create all necessary database tables for the gym management system.</p>
            <a href="migrate_data.php" class="btn">Create Tables</a>
        </div>
        
        <div class="step">
            <h3>Step 2: Insert Sample Data</h3>
            <p>Populate the database with sample data for testing purposes.</p>
            <p><a href="import_all_data.php" class="btn">Import All Data at Once</a></p>
            <p>Or import each type of data individually:</p>
            <ol>
                <li><a href="insert_trainers_data.php">Insert Trainers Data</a></li>
                <li><a href="insert_members_data.php">Insert Members Data</a></li>
                <li><a href="insert_equipment_data.php">Insert Equipment Data</a></li>
                <li><a href="insert_schedules_data.php">Insert Class Schedules Data</a></li>
            </ol>
            <p><small>Note: Each script will clear existing data in the respective table before inserting new records.</small></p>
        </div>
        
        <div class="step">
            <h3>Step 3: View Data in phpMyAdmin</h3>
            <p>Verify that the data has been successfully imported by viewing it in phpMyAdmin.</p>
            <a href="http://localhost/phpmyadmin/index.php?route=/database/structure&db=<?php echo $db_name; ?>" target="_blank" class="btn">Open in phpMyAdmin</a>
        </div>
        
        <div class="step">
            <h3>Step 4: Return to Application</h3>
            <p>Once the database setup is complete, you can log in to the application using the default credentials:</p>
            <ul>
                <li>Username: <strong>admin</strong></li>
                <li>Password: <strong>admin123</strong></li>
            </ul>
            <a href="loginPage.html" class="btn">Go to Login Page</a>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="setup-container">
        <h2>Useful Links</h2>
        <ul>
            <li><a href="http://localhost/phpmyadmin/" target="_blank">phpMyAdmin</a> - Database Management</li>
            <li><a href="http://localhost:8000/loginPage.html">Login Page</a> - Application Login</li>
            <li><a href="http://localhost:8000/homepage.html">Homepage</a> - Application Homepage</li>
            <li><a href="http://localhost:8000/db_setup.php">Database Connection Check</a> - Check database connection</li>
            <li><a href="http://localhost:8000/phpinfo.php" target="_blank">PHP Info</a> - View PHP Configuration</li>
        </ul>
    </div>
</body>
</html>
<?php $conn->close(); ?> 