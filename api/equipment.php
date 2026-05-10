<?php
// Include database configuration
require_once '../config.php';

// Get the HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// Handle different HTTP methods
switch ($method) {
    case 'GET':
        // Get all equipment or a specific item by ID
        if (isset($_GET['id'])) {
            $id = $conn->real_escape_string($_GET['id']);
            $sql = "SELECT * FROM equipment WHERE id = '$id'";
            $result = $conn->query($sql);
            
            if ($result && $result->num_rows > 0) {
                $equipment = $result->fetch_assoc();
                echo json_encode(['success' => true, 'data' => $equipment]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Equipment not found.']);
            }
        } else {
            $sql = "SELECT * FROM equipment";
            $result = $conn->query($sql);
            
            if ($result) {
                $equipmentItems = [];
                while ($row = $result->fetch_assoc()) {
                    $equipmentItems[] = $row;
                }
                echo json_encode(['success' => true, 'data' => $equipmentItems]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
            }
        }
        break;
        
    case 'POST':
        // Add a new equipment item
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            // Fallback to POST variables if JSON data not found
            $data = $_POST;
        }
        
        // Calculate totalValue based on price and quantity
        if (isset($data['price']) && isset($data['quantity'])) {
            $data['totalValue'] = $data['price'] * $data['quantity'];
        }
        
        // Current date for purchaseDate if not provided
        if (!isset($data['purchaseDate'])) {
            $data['purchaseDate'] = date('Y-m-d');
        }
        
        // Default maintenanceDate as 90 days from now
        if (!isset($data['maintenanceDate'])) {
            $data['maintenanceDate'] = date('Y-m-d', strtotime('+90 days'));
        }
        
        // Fields to insert
        $fields = ['name', 'type', 'quantity', 'price', 'totalValue', '`condition`', 'purchaseDate', 'maintenanceDate'];
        $values = [];
        $placeholders = [];
        $types = '';
        
        foreach ($fields as $field) {
            $fieldName = str_replace('`', '', $field); // Remove backticks for associative array access
            if (isset($data[$fieldName])) {
                $values[] = $data[$fieldName];
                $placeholders[] = '?';
                $types .= 's'; // Assuming all are strings, adjust if needed
            } else {
                // Add default empty values for required fields
                if ($fieldName === 'name' || $fieldName === 'type' || $fieldName === 'condition') {
                    $values[] = '';
                    $placeholders[] = '?';
                    $types .= 's';
                } else if ($fieldName === 'quantity' || $fieldName === 'price' || $fieldName === 'totalValue') {
                    $values[] = 0;
                    $placeholders[] = '?';
                    $types .= 's';
                }
            }
        }
        
        if (count($values) > 0) {
            $sql = "INSERT INTO equipment (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
            $stmt = $conn->prepare($sql);
            
            if ($stmt) {
                $stmt->bind_param($types, ...$values);
                
                if ($stmt->execute()) {
                    echo json_encode(['success' => true, 'message' => 'Equipment added successfully', 'id' => $conn->insert_id]);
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
        // Update an existing equipment item
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (isset($data['id'])) {
            $id = $conn->real_escape_string($data['id']);
            unset($data['id']); // Remove ID from the data to be updated
            
            $updates = [];
            foreach ($data as $key => $value) {
                // If the key is 'condition', escape it with backticks
                $escapedKey = ($key === 'condition') ? "`condition`" : $key;
                $updates[] = "$escapedKey = '" . $conn->real_escape_string($value) . "'";
            }
            
            $sql = "UPDATE equipment SET " . implode(', ', $updates) . " WHERE id = '$id'";
            
            if ($conn->query($sql)) {
                echo json_encode(['success' => true, 'message' => 'Equipment updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Equipment ID is required']);
        }
        break;
        
    case 'DELETE':
        // Delete an equipment item
        $id = null;
        
        if (isset($_GET['id'])) {
            $id = $conn->real_escape_string($_GET['id']);
        } else {
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['id'])) {
                $id = $conn->real_escape_string($data['id']);
            }
        }
        
        if ($id) {
            $sql = "DELETE FROM equipment WHERE id = '$id'";
            
            if ($conn->query($sql)) {
                echo json_encode(['success' => true, 'message' => 'Equipment deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Equipment ID is required']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}

$conn->close();
?> 