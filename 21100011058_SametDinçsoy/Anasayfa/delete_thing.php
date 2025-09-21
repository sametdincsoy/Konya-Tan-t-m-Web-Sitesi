<?php
// Prevent any output before JSON response
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

// Check if thing_id is provided
if (!isset($_POST['thing_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Thing ID is required']);
    exit;
}

require_once 'db_connection.php';

try {
    // Prepare the SQL statement
    $sql = "DELETE FROM `things to do` WHERE par = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $conn->error);
    }
    
    // Bind the parameter
    if (!$stmt->bind_param("i", $_POST['thing_id'])) {
        throw new Exception("Failed to bind parameters: " . $stmt->error);
    }
    
    // Execute the statement
    if (!$stmt->execute()) {
        throw new Exception("Failed to execute statement: " . $stmt->error);
    }
    
    // Check if any row was affected
    if ($stmt->affected_rows > 0) {
        echo json_encode(['status' => 'success', 'message' => 'Activity deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No activity found with the provided ID']);
    }
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?> 