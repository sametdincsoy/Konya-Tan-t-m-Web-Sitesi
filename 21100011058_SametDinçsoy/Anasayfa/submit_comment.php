<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['kullanici_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Yorum yapmak için giriş yapmalısınız'
    ]);
    exit;
}

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'tanitim_sitesi';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    if (!isset($_POST['mekan_id']) || !isset($_POST['yorum_metni'])) {
        throw new Exception('Gerekli alanlar eksik');
    }
    
    $mekan_id = $_POST['mekan_id'];
    $yorum_metni = trim($_POST['yorum_metni']);
    $kullanici_id = $_SESSION['kullanici_id'];
    
    if (empty($yorum_metni)) {
        throw new Exception('Yorum metni boş olamaz');
    }
    
    $stmt = $conn->prepare("
        INSERT INTO yorumlar (mekan_id, kullanici_id, yorum_metni) 
        VALUES (:mekan_id, :kullanici_id, :yorum_metni)
    ");
    
    $stmt->bindParam(':mekan_id', $mekan_id);
    $stmt->bindParam(':kullanici_id', $kullanici_id);
    $stmt->bindParam(':yorum_metni', $yorum_metni);
    
    $stmt->execute();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Yorumunuz başarıyla eklendi'
    ]);
    
} catch(Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

$conn = null;
?> 