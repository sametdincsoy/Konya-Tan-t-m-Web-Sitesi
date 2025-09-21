<?php
header('Content-Type: application/json');
require_once 'db_connection.php';

if (!isset($_GET['search'])) {
    echo json_encode(['status' => 'error', 'message' => 'Search term is required']);
    exit;
}

$search = $_GET['search'];

try {
    // Search in places
    $placesSql = "SELECT mekan_id, mekan_adi, mekan_resim, mekan_konum, mekan_aciklama, 'place' as type 
                  FROM mekanlar 
                  WHERE mekan_adi LIKE ? 
                  LIMIT 5";
                  
    $placesStmt = $conn->prepare($placesSql);
    
    if (!$placesStmt) {
        throw new Exception("Failed to prepare places statement: " . $conn->error);
    }
    
    $searchTerm = "%" . $search . "%";
    if (!$placesStmt->bind_param("s", $searchTerm)) {
        throw new Exception("Failed to bind places parameters: " . $placesStmt->error);
    }
    
    if (!$placesStmt->execute()) {
        throw new Exception("Failed to execute places statement: " . $placesStmt->error);
    }
    
    $placesResult = $placesStmt->get_result();
    $places = [];
    
    while ($row = $placesResult->fetch_assoc()) {
        $places[] = $row;
    }
    
    // Search in cuisine
    $cuisineSql = "SELECT id, yemek_adi as name, yemek_resmi as image, yemek_aciklama as description, 'cuisine' as type 
                   FROM cuisine 
                   WHERE yemek_adi LIKE ? 
                   LIMIT 5";
                   
    $cuisineStmt = $conn->prepare($cuisineSql);
    
    if (!$cuisineStmt) {
        throw new Exception("Failed to prepare cuisine statement: " . $conn->error);
    }
    
    if (!$cuisineStmt->bind_param("s", $searchTerm)) {
        throw new Exception("Failed to bind cuisine parameters: " . $cuisineStmt->error);
    }
    
    if (!$cuisineStmt->execute()) {
        throw new Exception("Failed to execute cuisine statement: " . $cuisineStmt->error);
    }
    
    $cuisineResult = $cuisineStmt->get_result();
    $cuisine = [];
    
    while ($row = $cuisineResult->fetch_assoc()) {
        $cuisine[] = $row;
    }
    
    // Combine results
    $results = [
        'places' => $places,
        'cuisine' => $cuisine
    ];
    
    echo json_encode([
        'status' => 'success',
        'data' => $results
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($placesStmt)) {
        $placesStmt->close();
    }
    if (isset($cuisineStmt)) {
        $cuisineStmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?> 