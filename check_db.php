<?php
require_once 'config.php';

// Set appropriate header for JSON output
header('Content-Type: application/json');

// Function to get all tables and their information
function getAllTablesInfo($conn) {
    $tables = [];
    
    try {
        // Get all tables
        $tablesResult = $conn->query('SHOW TABLES');
        
        if (!$tablesResult) {
            return ["error" => "Failed to fetch tables: " . $conn->error];
        }

        while ($table = $tablesResult->fetch_array(MYSQLI_NUM)) {
            $tableName = $table[0];
            $tableInfo = [];

            // Get structure information
            $columnsResult = $conn->query("DESCRIBE `$tableName`");
            if (!$columnsResult) {
                $tableInfo["error"] = "Failed to get columns for $tableName: " . $conn->error;
                continue;
            }

            $columns = [];
            while ($column = $columnsResult->fetch_assoc()) {
                $columns[] = $column;
            }
            $tableInfo["columns"] = $columns;

            // Get row count
            $countResult = $conn->query("SELECT COUNT(*) as count FROM `$tableName`");
            if ($countResult) {
                $countRow = $countResult->fetch_assoc();
                $tableInfo["row_count"] = (int)$countRow["count"];
            } else {
                $tableInfo["row_count_error"] = "Failed to get row count: " . $conn->error;
            }

            $tables[$tableName] = $tableInfo;
        }
        
        return $tables;
    } catch (Exception $e) {
        return ["error" => "Exception: " . $e->getMessage()];
    }
}

// Get table information
$tablesInfo = getAllTablesInfo($conn);

// Output as JSON
echo json_encode($tablesInfo, JSON_PRETTY_PRINT);

// Close the connection
$conn->close();
?> 