<?php
header('Content-Type: application/json');

$servername = 'localhost';  
$username = 'root';  
$password = '';  
$dbname = 'tanitim_sitesi';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get the image with id = 1
    $stmt = $conn->prepare("SELECT * FROM `index` WHERE id = 1");
    $stmt->execute();
    
    // Fetch the result
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        // Return the image data
        echo json_encode([
            'status' => 'success',
            'data' => $result
        ]);
    } else {
        throw new Exception("Image not found");
    }
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

$conn = null;
?> 