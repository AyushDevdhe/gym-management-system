<?php
// Include database configuration
require_once '../config.php';

// Get the HTTP method
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // Get login data
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        // Fallback to POST variables if JSON data not found
        $data = $_POST;
    }
    
    if (isset($data['username']) && isset($data['password'])) {
        $username = $conn->real_escape_string($data['username']);
        $password = $data['password'];
        
        // Check if username is an email
        $sql = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Update last login time
                $userId = $user['id'];
                $updateSql = "UPDATE users SET lastLogin = NOW() WHERE id = $userId";
                $conn->query($updateSql);
                
                // Create a session token
                $token = bin2hex(random_bytes(32));
                
                // Return user data and token (excluding password)
                unset($user['password']);
                echo json_encode([
                    'success' => true,
                    'message' => 'Login successful',
                    'token' => $token,
                    'user' => $user
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Incorrect password'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'User not found'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Username and password are required'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
}

$conn->close();
?> 