<?php
header('Content-Type: application/json');

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'tanitim_sitesi';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $username = $_GET['username'] ?? '';
    
    if (empty($username)) {
        throw new Exception('Username is required');
    }
    
    $stmt = $conn->prepare("SELECT kullanici_adi, e_posta FROM kullanicilar WHERE kullanici_adi = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo json_encode($user);
    } else {
        echo json_encode(['error' => 'User not found']);
    }
} catch(Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

$conn = null;
?> 