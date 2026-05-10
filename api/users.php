<?php
// Include database configuration
require_once '../config.php';

// Function to send consistent JSON responses
function sendJsonResponse($success, $message, $data = null, $statusCode = 200) {
    // Make sure we haven't already sent headers
    if (!headers_sent()) {
        header('Content-Type: application/json');
        http_response_code($statusCode);
    }
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Handle OPTIONS request for CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
    header('Access-Control-Allow-Headers: Content-Type');
    exit;
}

// Get the HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// Handle different HTTP methods
switch ($method) {
    case 'GET':
        // Get users (only non-sensitive fields)
        if (isset($_GET['id'])) {
            // Get a specific user
            $id = $_GET['id'];
            $sql = "SELECT id, username, email, name, role, lastLogin, createdAt FROM users WHERE id = ?";
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) {
                sendJsonResponse(false, 'Error preparing statement: ' . $conn->error, null, 500);
            }
            
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                sendJsonResponse(true, 'User retrieved successfully', $user, 200);
            } else {
                sendJsonResponse(false, 'User not found', null, 404);
            }
            
            $stmt->close();
        } else {
            // Get all users
            $sql = "SELECT id, username, email, name, role, lastLogin, createdAt FROM users ORDER BY id DESC";
            $result = $conn->query($sql);
            
            if ($result === false) {
                sendJsonResponse(false, 'Error querying users: ' . $conn->error, null, 500);
            }
            
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            
            sendJsonResponse(true, 'Users retrieved successfully', $users, 200);
        }
        break;
        
    case 'POST':
        // Add a new user
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            sendJsonResponse(false, 'Invalid JSON data', null, 400);
        }
        
        // Validate required fields
        $requiredFields = ['username', 'email', 'name', 'role'];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                sendJsonResponse(false, "Missing required field: $field", null, 400);
            }
        }
        
        // Handle password - if coming from localStorage, might not have a proper hash
        if (isset($data['password'])) {
            // Check if the password is already hashed (starts with $2y$)
            if (strpos($data['password'], '$2y$') !== 0) {
                // Hash the password
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }
        } else {
            // Generate a random password
            $randomPassword = bin2hex(random_bytes(8));
            $data['password'] = password_hash($randomPassword, PASSWORD_DEFAULT);
        }
        
        // Remove id if present (to avoid conflicts)
        if (isset($data['id'])) {
            unset($data['id']);
        }
        
        // Build field list and values for SQL
        $fields = [];
        $values = [];
        $placeholders = [];
        
        foreach ($data as $key => $value) {
            $fields[] = $key;
            $values[] = $value;
            $placeholders[] = '?';
        }
        
        $sql = "INSERT INTO users (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            sendJsonResponse(false, 'Error preparing statement: ' . $conn->error, null, 500);
        }
        
        // Create dynamic parameter binding
        $types = str_repeat('s', count($values));
        $stmt->bind_param($types, ...$values);
        
        if ($stmt->execute()) {
            $newId = $stmt->insert_id;
            sendJsonResponse(true, 'User added successfully', ['id' => $newId], 201);
        } else {
            // Check for duplicate key errors
            if ($stmt->errno === 1062) { // Duplicate entry error code
                sendJsonResponse(false, 'User already exists (username or email is already taken)', null, 409);
            } else {
                sendJsonResponse(false, 'Error adding user: ' . $stmt->error, null, 500);
            }
        }
        
        $stmt->close();
        break;
        
    case 'PUT':
        // Update a user
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            sendJsonResponse(false, 'Invalid JSON data', null, 400);
        }
        
        // Get user ID from the query string or data
        $id = isset($_GET['id']) ? $_GET['id'] : (isset($data['id']) ? $data['id'] : null);
        
        if (!$id) {
            sendJsonResponse(false, 'User ID is required', null, 400);
        }
        
        // Remove ID from data if it exists
        if (isset($data['id'])) {
            unset($data['id']);
        }
        
        // Handle password - if coming from localStorage, might not have a proper hash
        if (isset($data['password'])) {
            // Check if the password is already hashed (starts with $2y$)
            if (strpos($data['password'], '$2y$') !== 0) {
                // Hash the password
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }
        }
        
        // Build SET clause for SQL
        $setClause = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            $setClause[] = "$key = ?";
            $values[] = $value;
        }
        
        $sql = "UPDATE users SET " . implode(', ', $setClause) . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            sendJsonResponse(false, 'Error preparing statement: ' . $conn->error, null, 500);
        }
        
        // Add ID to values for WHERE clause
        $values[] = $id;
        
        // Create dynamic parameter binding
        $types = str_repeat('s', count($values) - 1) . 'i'; // All string values plus integer ID
        $stmt->bind_param($types, ...$values);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                sendJsonResponse(true, 'User updated successfully', ['id' => $id], 200);
            } else {
                sendJsonResponse(true, 'No changes made or user not found', ['id' => $id], 200);
            }
        } else {
            // Check for duplicate key errors
            if ($stmt->errno === 1062) { // Duplicate entry error code
                sendJsonResponse(false, 'Update failed: username or email is already taken', null, 409);
            } else {
                sendJsonResponse(false, 'Error updating user: ' . $stmt->error, null, 500);
            }
        }
        
        $stmt->close();
        break;
        
    case 'DELETE':
        // Delete a user
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        
        if (!$id) {
            sendJsonResponse(false, 'User ID is required', null, 400);
        }
        
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            sendJsonResponse(false, 'Error preparing statement: ' . $conn->error, null, 500);
        }
        
        $stmt->bind_param('i', $id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                sendJsonResponse(true, 'User deleted successfully', ['id' => $id], 200);
            } else {
                sendJsonResponse(false, 'User not found', null, 404);
            }
        } else {
            sendJsonResponse(false, 'Error deleting user: ' . $stmt->error, null, 500);
        }
        
        $stmt->close();
        break;
        
    default:
        sendJsonResponse(false, 'Unsupported request method', null, 405);
        break;
}

// Close connection
$conn->close();
?> 