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
        // Get members
        if (isset($_GET['id'])) {
            // Get a specific member
            $id = $_GET['id'];
            $sql = "SELECT * FROM members WHERE id = ?";
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) {
                sendJsonResponse(false, 'Error preparing statement: ' . $conn->error, null, 500);
            }
            
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $member = $result->fetch_assoc();
                sendJsonResponse(true, 'Member retrieved successfully', $member, 200);
            } else {
                sendJsonResponse(false, 'Member not found', null, 404);
            }
            
            $stmt->close();
        } else {
            // Get all members
            $sql = "SELECT * FROM members ORDER BY id DESC";
            $result = $conn->query($sql);
            
            if ($result === false) {
                sendJsonResponse(false, 'Error querying members: ' . $conn->error, null, 500);
            }
            
            $members = [];
            while ($row = $result->fetch_assoc()) {
                $members[] = $row;
            }
            
            sendJsonResponse(true, 'Members retrieved successfully', $members, 200);
        }
        break;
        
    case 'POST':
        // Add a new member
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            sendJsonResponse(false, 'Invalid JSON data', null, 400);
        }
        
        // Validate required fields
        $requiredFields = ['firstName', 'lastName', 'email', 'phone'];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                sendJsonResponse(false, "Missing required field: $field", null, 400);
            }
        }
        
        // Add fullName field if not provided
        if (!isset($data['fullName'])) {
            $data['fullName'] = $data['firstName'] . ' ' . $data['lastName'];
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
        
        $sql = "INSERT INTO members (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            sendJsonResponse(false, 'Error preparing statement: ' . $conn->error, null, 500);
        }
        
        // Create dynamic parameter binding
        $types = str_repeat('s', count($values));
        $stmt->bind_param($types, ...$values);
        
        if ($stmt->execute()) {
            $newId = $stmt->insert_id;
            sendJsonResponse(true, 'Member added successfully', ['id' => $newId], 201);
        } else {
            sendJsonResponse(false, 'Error adding member: ' . $stmt->error, null, 500);
        }
        
        $stmt->close();
        break;
        
    case 'PUT':
        // Update a member
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            sendJsonResponse(false, 'Invalid JSON data', null, 400);
            exit;
        }
        
        // Get member ID from the query string or data
        $id = isset($_GET['id']) ? $_GET['id'] : (isset($data['id']) ? $data['id'] : null);
        
        if (!$id) {
            sendJsonResponse(false, 'Member ID is required', null, 400);
            exit;
        }
        
        // Remove ID from data if it exists
        if (isset($data['id'])) {
            unset($data['id']);
        }
        
        // Update fullName if first or last name was changed
        if ((isset($data['firstName']) || isset($data['lastName'])) && !isset($data['fullName'])) {
            // Get current member data
            $currentSql = "SELECT firstName, lastName FROM members WHERE id = ?";
            $currentStmt = $conn->prepare($currentSql);
            $currentStmt->bind_param('i', $id);
            $currentStmt->execute();
            $currentResult = $currentStmt->get_result();
            $currentMember = $currentResult->fetch_assoc();
            $currentStmt->close();
            
            $firstName = isset($data['firstName']) ? $data['firstName'] : $currentMember['firstName'];
            $lastName = isset($data['lastName']) ? $data['lastName'] : $currentMember['lastName'];
            $data['fullName'] = $firstName . ' ' . $lastName;
        }
        
        // Build SET clause for SQL
        $setClause = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            $setClause[] = "$key = ?";
            $values[] = $value;
        }
        
        $sql = "UPDATE members SET " . implode(', ', $setClause) . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            sendJsonResponse(false, 'Error preparing statement: ' . $conn->error, null, 500);
            exit;
        }
        
        // Add ID to values for WHERE clause
        $values[] = $id;
        
        // Create dynamic parameter binding
        $types = str_repeat('s', count($values) - 1) . 'i'; // All string values plus integer ID
        $stmt->bind_param($types, ...$values);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                sendJsonResponse(true, 'Member updated successfully', ['id' => $id], 200);
            } else {
                sendJsonResponse(true, 'No changes made or member not found', ['id' => $id], 200);
            }
        } else {
            sendJsonResponse(false, 'Error updating member: ' . $stmt->error, null, 500);
        }
        
        $stmt->close();
        break;
        
    case 'DELETE':
        // Delete a member
        // Get member ID from query string or JSON data
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        
        if (!$id) {
            $data = json_decode(file_get_contents('php://input'), true);
            $id = isset($data['id']) ? $data['id'] : null;
        }
        
        if (!$id) {
            sendJsonResponse(false, 'Member ID is required', null, 400);
            exit;
        }
        
        $sql = "DELETE FROM members WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            sendJsonResponse(false, 'Error preparing statement: ' . $conn->error, null, 500);
            exit;
        }
        
        $stmt->bind_param('i', $id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                sendJsonResponse(true, 'Member deleted successfully', null, 200);
            } else {
                sendJsonResponse(false, 'Member not found', null, 404);
            }
        } else {
            sendJsonResponse(false, 'Error deleting member: ' . $stmt->error, null, 500);
        }
        
        $stmt->close();
        break;
        
    default:
        sendJsonResponse(false, 'Method not allowed', null, 405);
        break;
}

// Close the database connection
$conn->close();
?> 