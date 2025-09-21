<?php
// Prevent any output before JSON response
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');
require_once 'db_connection.php';

try {
    if (!$conn) {
        throw new Exception("Database connection failed");
    }

    // First check if table exists
    $tableCheck = $conn->query("SHOW TABLES LIKE 'things to do'");
    if ($tableCheck->num_rows == 0) {
        throw new Exception("Table 'things to do' does not exist");
    }

    // Use a simpler query first to test
    $query = "SELECT * FROM `things to do`";
    $result = $conn->query($query);
    
    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }
    
    $data = array();
    while ($row = $result->fetch_assoc()) {
        // Map the 'par' column to 'id' for the frontend
        $row['id'] = $row['par'];
        unset($row['par']);
        
        // Handle empty image paths
        if (empty($row['mekan_resim'])) {
            $row['mekan_resim'] = 'images/placeholder.jpg'; // Default image path
        }
        
        $data[] = $row;
    }
    
    $response = [
        'status' => 'success',
        'data' => $data
    ];
    
    $jsonResponse = json_encode($response);
    if ($jsonResponse === false) {
        throw new Exception("JSON encoding failed: " . json_last_error_msg());
    }
    
    echo $jsonResponse;
} catch (Exception $e) {
    $errorResponse = [
        'status' => 'error',
        'message' => $e->getMessage()
    ];
    
    $jsonError = json_encode($errorResponse);
    if ($jsonError === false) {
        // If even the error response can't be JSON encoded, send a basic error
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(['status' => 'error', 'message' => 'Internal server error']);
    } else {
        echo $jsonError;
    }
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?> 