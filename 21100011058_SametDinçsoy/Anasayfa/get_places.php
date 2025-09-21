<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');
require_once 'db_connection.php';

try {
    // Get categories
    $categoriesQuery = "SELECT DISTINCT kategori FROM `mekanlar`";
    $categoriesResult = $conn->query($categoriesQuery);
    
    if (!$categoriesResult) {
        throw new Exception("Error fetching categories: " . $conn->error);
    }
    
    $categories = [];
    while ($row = $categoriesResult->fetch_assoc()) {
        $categories[] = $row['kategori'];
    }
    
    // If category is specified, get places for that category
    if (isset($_GET['category'])) {
        $category = $_GET['category'];
        $placesQuery = "SELECT * FROM `mekanlar` WHERE kategori = ?";
        $stmt = $conn->prepare($placesQuery);
        
        if (!$stmt) {
            throw new Exception("Error preparing places query: " . $conn->error);
        }
        
        $stmt->bind_param("s", $category);
        
        if (!$stmt->execute()) {
            throw new Exception("Error executing places query: " . $stmt->error);
        }
        
        $result = $stmt->get_result();
        $places = [];
        
        while ($row = $result->fetch_assoc()) {
            $places[] = $row;
        }
        
        echo json_encode([
            'status' => 'success',
            'categories' => $categories,
            'data' => $places
        ]);
    } else {
        // If no category specified, just return categories
        echo json_encode([
            'status' => 'success',
            'categories' => $categories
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