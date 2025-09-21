<?php
header('Content-Type: application/json');

$servername = 'localhost';  
$username = 'root';  
$password = '';  
$dbname = 'tanitim_sitesi';

try {
    // Create connection
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT id, yemek_adi, yemek_resmi, yemek_aciklama FROM cuisine");
    $stmt->execute();
    
    // Fetch all results
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Process image paths
    foreach ($results as &$result) {
        // If the image path is a base64 string, keep it as is
        if (strpos($result['yemek_resmi'], 'data:image') === 0) {
            continue;
        }
        
        // Remove any leading slashes from the path
        if (!empty($result['yemek_resmi'])) {
            $result['yemek_resmi'] = ltrim($result['yemek_resmi'], '/');
        }
    }
    
    echo json_encode([
        'status' => 'success',
        'data' => $results
    ]);
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

$conn = null;
?> 