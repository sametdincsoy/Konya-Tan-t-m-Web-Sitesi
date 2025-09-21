<?php
header('Content-Type: application/json');
require_once 'db_connection.php';

if (!isset($_GET['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'ID is required']);
    exit;
}

try {
    $sql = "SELECT * FROM `mekanlar` WHERE mekan_id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $conn->error);
    }
    
    if (!$stmt->bind_param("i", $_GET['id'])) {
        throw new Exception("Failed to bind parameters: " . $stmt->error);
    }
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to execute statement: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $place = $result->fetch_assoc();
    
    if ($place) {
        echo json_encode([
            'status' => 'success',
            'data' => $place
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Place not found'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?> 