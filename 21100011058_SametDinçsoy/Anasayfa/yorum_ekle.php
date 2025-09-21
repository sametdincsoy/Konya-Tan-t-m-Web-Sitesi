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
    $mekan_id = $_POST['mekan_id'] ?? null;
    $kullanici_id = $_POST['kullanici_id'] ?? null;
    $yorum_metni = $_POST['yorum_metni'] ?? null;

    if (!$mekan_id || !$kullanici_id || !$yorum_metni) {
        echo json_encode(['success' => false, 'message' => 'Eksik parametreler']);
        exit;
    }

    // Önce tabloyu kontrol et
    $check_table = $conn->query("SHOW TABLES LIKE 'yorumlar'");
    if ($check_table->num_rows == 0) {
        // Tablo yoksa oluştur
        $create_table = "CREATE TABLE yorumlar (
            yorum_id INT AUTO_INCREMENT PRIMARY KEY,
            mekan_id INT NOT NULL,
            kullanici_id INT NOT NULL,
            yorum_metni TEXT NOT NULL,
            tarih DATETIME DEFAULT CURRENT_TIMESTAMP,
            status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
            FOREIGN KEY (mekan_id) REFERENCES mekanlar(mekan_id),
            FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(kullanici_id)
        )";
        
        if (!$conn->query($create_table)) {
            echo json_encode(['success' => false, 'message' => 'Tablo oluşturma hatası: ' . $conn->error]);
            exit;
        }
    }

    // Yorumu ekle
    $sql = "INSERT INTO yorumlar (mekan_id, kullanici_id, yorum_metni, status) VALUES (?, ?, ?, 'pending')";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("iis", $mekan_id, $kullanici_id, $yorum_metni);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Yorum başarıyla eklendi ve onay bekliyor']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Yorum eklenirken bir hata oluştu: ' . $stmt->error]);
        }
        
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Sorgu hazırlama hatası: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek yöntemi']);
}

$conn->close();
?> 