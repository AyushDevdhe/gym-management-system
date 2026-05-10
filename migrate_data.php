<?php
// Include database configuration
require_once 'config.php';

// Function to create additional tables if needed
function createAdditionalTables($conn) {
    // Create trainers table
    $sql = "CREATE TABLE IF NOT EXISTS trainers (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        firstName VARCHAR(50) NOT NULL,
        lastName VARCHAR(50) NOT NULL,
        fullName VARCHAR(100) NOT NULL,
        gender VARCHAR(10) NOT NULL,
        specialization VARCHAR(50) NOT NULL,
        experience INT NOT NULL,
        phone VARCHAR(20),
        email VARCHAR(100) NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'Active',
        hireDate DATETIME NOT NULL,
        clients TEXT,
        schedule TEXT,
        createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (!$conn->query($sql)) {
        echo "Error creating trainers table: " . $conn->error . "<br>";
    } else {
        echo "Trainers table created successfully<br>";
    }
    
    // Create staff table
    $sql = "CREATE TABLE IF NOT EXISTS staff (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        firstName VARCHAR(50) NOT NULL,
        lastName VARCHAR(50) NOT NULL,
        fullName VARCHAR(100) NOT NULL,
        gender VARCHAR(10) NOT NULL,
        designation VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL,
        address TEXT,
        phone VARCHAR(20),
        status VARCHAR(20) NOT NULL DEFAULT 'Active',
        hireDate DATETIME NOT NULL,
        department VARCHAR(50) NOT NULL,
        createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (!$conn->query($sql)) {
        echo "Error creating staff table: " . $conn->error . "<br>";
    } else {
        echo "Staff table created successfully<br>";
    }
    
    // Create equipment table
    $sql = "CREATE TABLE IF NOT EXISTS equipment (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        type VARCHAR(50) NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        totalValue DECIMAL(10,2) NOT NULL,
        condition_status VARCHAR(20) NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'Active',
        lastMaintenance DATETIME DEFAULT NULL,
        nextMaintenance DATETIME NOT NULL,
        createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (!$conn->query($sql)) {
        echo "Error creating equipment table: " . $conn->error . "<br>";
    } else {
        echo "Equipment table created successfully<br>";
    }
    
    // Create schedules table
    $sql = "CREATE TABLE IF NOT EXISTS schedules (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        date DATE NOT NULL,
        startTime TIME NOT NULL,
        endTime TIME NOT NULL,
        trainer VARCHAR(100) NOT NULL,
        capacity INT NOT NULL,
        type VARCHAR(50) NOT NULL,
        description TEXT,
        currentAttendees INT NOT NULL DEFAULT 0,
        attendees TEXT,
        status VARCHAR(20) NOT NULL DEFAULT 'Scheduled',
        room VARCHAR(50) NOT NULL,
        createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (!$conn->query($sql)) {
        echo "Error creating schedules table: " . $conn->error . "<br>";
    } else {
        echo "Schedules table created successfully<br>";
    }
    
    // Create attendance table
    $sql = "CREATE TABLE IF NOT EXISTS attendance (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        memberId INT NOT NULL,
        memberName VARCHAR(100) NOT NULL,
        classId INT DEFAULT NULL,
        className VARCHAR(100) NOT NULL,
        checkInTime DATETIME NOT NULL,
        checkedBy VARCHAR(100) NOT NULL,
        checkedByRole VARCHAR(20) NOT NULL,
        notes TEXT,
        createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (!$conn->query($sql)) {
        echo "Error creating attendance table: " . $conn->error . "<br>";
    } else {
        echo "Attendance table created successfully<br>";
    }
}

// Create additional tables
createAdditionalTables($conn);

// Output a message
echo "<h1>Database Setup Complete</h1>";
echo "<p>The following database has been set up: <strong>$db_name</strong></p>";
echo "<p>Tables created:</p>";
echo "<ul>";
echo "<li>users - For login credentials and user information</li>";
echo "<li>members - For gym member information</li>";
echo "<li>trainers - For trainer information</li>";
echo "<li>staff - For staff information</li>";
echo "<li>equipment - For gym equipment inventory</li>";
echo "<li>schedules - For class schedules</li>";
echo "<li>attendance - For member attendance tracking</li>";
echo "</ul>";

echo "<h2>Default Login Credentials</h2>";
echo "<p>Administrator: username: <strong>admin</strong>, password: <strong>admin123</strong></p>";
echo "<p>Staff: username: <strong>staff</strong>, password: <strong>staff123</strong></p>";

echo "<h2>Next Steps</h2>";
echo "<ol>";
echo "<li>Open <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a> to view your database</li>";
echo "<li>Return to your <a href='loginPage.html'>Gym Management System</a> to log in</li>";
echo "</ol>";

// Close connection
$conn->close();
?> 