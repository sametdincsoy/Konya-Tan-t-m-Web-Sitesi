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
    
    // Get form data
    $yemek_adi = $_POST['yemek_adi'];
    $yemek_resmi = $_POST['yemek_resmi'];
    $yemek_aciklama = $_POST['yemek_aciklama'];
    
    // Prepare SQL and bind parameters
    $stmt = $conn->prepare("INSERT INTO cuisine (yemek_adi, yemek_resmi, yemek_aciklama) VALUES (:yemek_adi, :yemek_resmi, :yemek_aciklama)");
    $stmt->bindParam(':yemek_adi', $yemek_adi);
    $stmt->bindParam(':yemek_resmi', $yemek_resmi);
    $stmt->bindParam(':yemek_aciklama', $yemek_aciklama);
    
    // Execute the statement
    $stmt->execute();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Dish added successfully',
        'data' => [
            'yemek_adi' => $yemek_adi,
            'yemek_resmi' => $yemek_resmi,
            'yemek_aciklama' => $yemek_aciklama
        ]
    ]);
    
} catch(Exception $e) {
    error_log("Error in add_cuisine.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

$conn = null;
?> 