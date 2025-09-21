<?php
header('Content-Type: application/json; charset=utf-8');

// Hata raporlamayı etkinleştir
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Veritabanı bağlantısı
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tanitim_sitesi";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Veritabanı bağlantı hatası: ' . $conn->connect_error]));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['yorum_id']) || !isset($_POST['kullanici_id']) || !isset($_POST['yanit_metni'])) {
        echo json_encode(['success' => false, 'message' => 'Eksik parametreler']);
        exit;
    }

    $yorum_id = $_POST['yorum_id'];
    $kullanici_id = $_POST['kullanici_id'];
    $yanit_metni = $_POST['yanit_metni'];

    // Yanıtı ekle
    $sql = "INSERT INTO yorum_yanitlari (yorum_id, kullanici_id, yanit_metni, status) VALUES (?, ?, ?, 'pending')";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("iis", $yorum_id, $kullanici_id, $yanit_metni);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Yanıtınız başarıyla eklendi ve onay bekliyor']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Yanıt eklenirken bir hata oluştu: ' . $stmt->error]);
        }
        
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Sorgu hazırlama hatası: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek']);
}

$conn->close();
?> 