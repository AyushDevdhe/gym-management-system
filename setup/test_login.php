<?php
// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'managemembers';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h1>Login Test Tool</h1>";
echo "<p>Connected to database successfully.</p>";

// Check if users table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
if ($tableCheck->num_rows === 0) {
    echo "<p>Users table does not exist. Creating it now...</p>";
    
    $createTable = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) NOT NULL DEFAULT 'member',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($createTable)) {
        echo "<p>Users table created successfully.</p>";
    } else {
        echo "<p>Error creating users table: " . $conn->error . "</p>";
    }
}

// Check if admin user exists
$adminCheck = $conn->query("SELECT * FROM users WHERE username = 'admin'");
$adminExists = $adminCheck->num_rows > 0;

if ($adminCheck->num_rows > 0) {
    $adminUser = $adminCheck->fetch_assoc();
    echo "<p>Admin user exists with ID: {$adminUser['id']}</p>";
    echo "<p>Current password hash: {$adminUser['password']}</p>";
} else {
    echo "<p>Admin user does not exist. Creating it now...</p>";
}

// Create admin user with password 'admin123'
if (isset($_POST['create_admin'])) {
    // Hash the password
    $password = 'admin123';
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    if ($adminExists) {
        // Update existing admin
        $updateAdmin = $conn->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
        $updateAdmin->bind_param("s", $passwordHash);
        
        if ($updateAdmin->execute()) {
            echo "<p>Admin password updated successfully.</p>";
        } else {
            echo "<p>Error updating admin: " . $updateAdmin->error . "</p>";
        }
        $updateAdmin->close();
    } else {
        // Create new admin
        $createAdmin = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $username = 'admin';
        $email = 'admin@divagym.com';
        $role = 'admin';
        $createAdmin->bind_param("ssss", $username, $email, $passwordHash, $role);
        
        if ($createAdmin->execute()) {
            echo "<p>Admin user created successfully.</p>";
        } else {
            echo "<p>Error creating admin: " . $createAdmin->error . "</p>";
        }
        $createAdmin->close();
    }
}

// Test login
if (isset($_POST['test_login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Get user from database
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            echo "<p style='color:green;font-weight:bold'>Login successful! User role: {$user['role']}</p>";
        } else {
            echo "<p style='color:red;font-weight:bold'>Incorrect password.</p>";
            echo "<p>Entered password: $password</p>";
            echo "<p>Stored hash: {$user['password']}</p>";
            
            // Test creating a hash and comparing
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            echo "<p>New hash for '$password': $newHash</p>";
            echo "<p>Verification result: " . (password_verify($password, $newHash) ? "Success" : "Failed") . "</p>";
        }
    } else {
        echo "<p style='color:red;font-weight:bold'>User not found.</p>";
    }
    $stmt->close();
}

$conn->close();
?>

<h2>Create/Reset Admin User</h2>
<form method="post">
    <p>This will create an admin user with username 'admin' and password 'admin123'</p>
    <button type="submit" name="create_admin">Create/Reset Admin User</button>
</form>

<h2>Test Login</h2>
<form method="post">
    <label for="username">Username/Email:</label>
    <input type="text" id="username" name="username" value="admin" required><br><br>
    
    <label for="password">Password:</label>
    <input type="text" id="password" name="password" value="admin123" required><br><br>
    
    <button type="submit" name="test_login">Test Login</button>
</form>

<h2>Local Storage Admin Credentials</h2>
<p>For local storage login, use:</p>
<ul>
    <li>Username: admin</li>
    <li>Password: admin123</li>
</ul>

<script>
    // Display local storage users if any
    const users = JSON.parse(localStorage.getItem('gym_users') || '[]');
    if (users.length > 0) {
        document.write('<h3>Current Local Storage Users:</h3>');
        document.write('<ul>');
        users.forEach(user => {
            document.write(`<li>${user.username} (${user.role}) - Password: ${user.password}</li>`);
        });
        document.write('</ul>');
    } else {
        document.write('<p>No users found in local storage.</p>');
    }
</script> 