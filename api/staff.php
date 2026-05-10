<?php
// Include database configuration
require_once '../config.php';

// Get the HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// Handle different HTTP methods
switch ($method) {
    case 'GET':
        // Get all staff or a specific staff member by ID
        if (isset($_GET['id'])) {
            $id = $conn->real_escape_string($_GET['id']);
            $sql = "SELECT * FROM staffregistration WHERE id = '$id'";
        } else {
            $sql = "SELECT * FROM staffregistration";
        }
        
        $result = $conn->query($sql);
        
        if ($result) {
            $staffMembers = [];
            while ($row = $result->fetch_assoc()) {
                $staffMembers[] = $row;
            }
            echo json_encode(['success' => true, 'data' => $staffMembers]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
        }
        break;
        
    case 'POST':
        // Add a new staff member
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            // Fallback to POST variables if JSON data not found
            $data = $_POST;
        }
        
        $fields = ['firstName', 'lastName', 'Gender', 'email', 'address', 'number', 'role', 'joinDate', 'salary', 'status'];
        $values = [];
        $placeholders = [];
        $types = '';
        
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $values[] = $data[$field];
                $placeholders[] = '?';
                $types .= 's'; // Assuming all are strings, adjust if needed
            }
        }
        
        if (count($values) > 0) {
            $sql = "INSERT INTO staffregistration (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
            $stmt = $conn->prepare($sql);
            
            if ($stmt) {
                $stmt->bind_param($types, ...$values);
                
                if ($stmt->execute()) {
                    echo json_encode(['success' => true, 'message' => 'Staff member added successfully', 'id' => $conn->insert_id]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
                }
                
                $stmt->close();
            } else {
                echo json_encode(['success' => false, 'message' => 'Error preparing statement: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'No valid fields provided']);
        }
        break;
        
    case 'PUT':
        // Update an existing staff member
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['id'])) {
            $id = $conn->real_escape_string($data['id']);
            unset($data['id']); // Remove ID from the data to be updated
            
            $updates = [];
            foreach ($data as $key => $value) {
                $updates[] = "$key = '" . $conn->real_escape_string($value) . "'";
            }
            
            $sql = "UPDATE staffregistration SET " . implode(', ', $updates) . " WHERE id = '$id'";
            
            if ($conn->query($sql)) {
                echo json_encode(['success' => true, 'message' => 'Staff member updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Staff ID is required']);
        }
        break;
        
    case 'DELETE':
        // Delete a staff member
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['id'])) {
            $id = $conn->real_escape_string($data['id']);
            $sql = "DELETE FROM staffregistration WHERE id = '$id'";
            
            if ($conn->query($sql)) {
                echo json_encode(['success' => true, 'message' => 'Staff member deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Staff ID is required']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}

$conn->close();
?> 