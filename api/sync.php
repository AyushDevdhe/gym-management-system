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
    header('Access-Control-Allow-Methods: GET, POST');
    header('Access-Control-Allow-Headers: Content-Type');
    exit;
}

// Only allow POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(false, 'Only POST method is allowed', null, 405);
}

// Get POST data
$postData = json_decode(file_get_contents('php://input'), true);

if (!$postData || !isset($postData['collections'])) {
    sendJsonResponse(false, 'Invalid JSON data or missing collections', null, 400);
}

// Define supported tables and their column mappings
$supportedTables = [
    'members' => [
        'table' => 'members',
        'id_field' => 'id'
    ],
    'users' => [
        'table' => 'users',
        'id_field' => 'id'
    ],
    'equipment' => [
        'table' => 'equipment',
        'id_field' => 'id'
    ],
    'trainers' => [
        'table' => 'trainers',
        'id_field' => 'id'
    ],
    'staff' => [
        'table' => 'staff',
        'id_field' => 'id'
    ]
];

// Prepare results
$results = [
    'success' => true,
    'inserted' => 0,
    'updated' => 0,
    'errors' => []
];

// Process each collection
foreach ($postData['collections'] as $collection => $items) {
    // Skip unsupported collections
    if (!isset($supportedTables[$collection])) {
        $results['errors'][] = "Collection '$collection' is not supported for sync";
        continue;
    }
    
    $tableInfo = $supportedTables[$collection];
    $tableName = $tableInfo['table'];
    $idField = $tableInfo['id_field'];
    
    // Process each item in the collection
    foreach ($items as $item) {
        // Skip items without valid ID field (except for new items)
        $isNewItem = !isset($item[$idField]) || empty($item[$idField]);
        
        // Handle special case for users (password hashing)
        if ($collection === 'users' && isset($item['password'])) {
            // Check if the password is already hashed (starts with $2y$)
            if (strpos($item['password'], '$2y$') !== 0) {
                // Hash the password
                $item['password'] = password_hash($item['password'], PASSWORD_DEFAULT);
            }
        }
        
        // Prepare SQL
        $fields = [];
        $values = [];
        $placeholders = [];
        $updateClauses = [];
        
        foreach ($item as $key => $value) {
            // Skip the ID field for update clauses and placeholders
            if ($key === $idField && !$isNewItem) {
                continue;
            }
            
            $fields[] = $key;
            $values[] = $value;
            $placeholders[] = '?';
            
            if (!$isNewItem) {
                $updateClauses[] = "$key = ?";
            }
        }
        
        if ($isNewItem) {
            // Insert new item
            $sql = "INSERT INTO $tableName (" . implode(', ', $fields) . ") 
                   VALUES (" . implode(', ', $placeholders) . ")";
                   
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) {
                $results['errors'][] = "Error preparing INSERT statement for $collection: " . $conn->error;
                continue;
            }
            
            // Create dynamic parameter binding
            $types = str_repeat('s', count($values));
            $stmt->bind_param($types, ...$values);
            
            if ($stmt->execute()) {
                $results['inserted']++;
            } else {
                // Check for duplicate key errors
                if ($stmt->errno === 1062) { // Duplicate entry error code
                    $results['errors'][] = "Item in $collection already exists (possible duplicate key)";
                } else {
                    $results['errors'][] = "Error inserting item in $collection: " . $stmt->error;
                }
            }
        } else {
            // Update existing item
            $sql = "UPDATE $tableName SET " . implode(', ', $updateClauses) . " WHERE $idField = ?";
            
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) {
                $results['errors'][] = "Error preparing UPDATE statement for $collection: " . $conn->error;
                continue;
            }
            
            // Add ID to values for WHERE clause
            $values[] = $item[$idField];
            
            // Create dynamic parameter binding
            $types = str_repeat('s', count($values) - 1) . 'i'; // All string values plus integer ID
            $stmt->bind_param($types, ...$values);
            
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    $results['updated']++;
                }
                // No rows affected could mean data is unchanged
            } else {
                $results['errors'][] = "Error updating item in $collection: " . $stmt->error;
            }
        }
        
        $stmt->close();
    }
}

// Return results
$results['success'] = empty($results['errors']);
sendJsonResponse(
    $results['success'], 
    $results['success'] ? 'Sync completed successfully' : 'Sync completed with errors',
    $results
);

// Close connection
$conn->close();
?> 