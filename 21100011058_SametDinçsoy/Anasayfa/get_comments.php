<?php
header('Content-Type: application/json');

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'tanitim_sitesi';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    if (!isset($_GET['mekan_id'])) {
        throw new Exception('Mekan ID gerekli');
    }
    
    $mekan_id = $_GET['mekan_id'];
    
    $stmt = $conn->prepare("
        SELECT y.yorum_id, y.yorum_metni, y.tarih, k.kullanici_adi 
        FROM yorumlar y 
        JOIN kullanicilar k ON y.kullanici_id = k.kullanici_id 
        WHERE y.mekan_id = :mekan_id 
        ORDER BY y.tarih DESC
    ");
    
    $stmt->bindParam(':mekan_id', $mekan_id);
    $stmt->execute();
    
    $yorumlar = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'status' => 'success',
        'data' => $yorumlar
    ]);
    
} catch(Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

$conn = null;
?> 