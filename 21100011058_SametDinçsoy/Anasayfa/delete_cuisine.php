<?php
header('Content-Type: application/json');

// Check if user is admin
$username = $_POST['username'] ?? '';
if ($username !== 'jax') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Unauthorized access'
    ]);
    exit;
}

$servername = 'localhost';  
$username = 'root';  
$password = '';  
$dbname = 'tanitim_sitesi';

try {
    // Create connection
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get cuisine ID
    $cuisine_id = $_POST['cuisine_id'];
    
    // Prepare SQL and bind parameters
    $stmt = $conn->prepare("DELETE FROM cuisine WHERE id = :cuisine_id");
    $stmt->bindParam(':cuisine_id', $cuisine_id);
    
    // Execute the statement
    $stmt->execute();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Dish deleted successfully'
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