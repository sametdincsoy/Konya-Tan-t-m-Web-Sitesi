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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['mekan_id'])) {
    $mekan_id = $_POST['mekan_id'];
    
    // Tablo yapısını kontrol et
    $check_table = $conn->query("SHOW TABLES LIKE 'yorumlar'");
    if ($check_table->num_rows == 0) {
        echo json_encode(['success' => false, 'message' => 'Yorumlar tablosu bulunamadı']);
        exit;
    }

    // Tablo yapısını kontrol et
    $check_columns = $conn->query("SHOW COLUMNS FROM yorumlar");
    $columns = [];
    while ($row = $check_columns->fetch_assoc()) {
        $columns[] = $row['Field'];
    }

    // Yorumları getir
    $sql = "SELECT y.yorum_id, y.yorum_metni, y.tarih, y.status, k.kullanici_adi, k.kullanici_id 
            FROM yorumlar y 
            JOIN kullanicilar k ON y.kullanici_id = k.kullanici_id 
            WHERE y.mekan_id = ? AND y.status = 'approved'
            ORDER BY y.tarih DESC";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $mekan_id);
        
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $yorumlar = array();
                while ($row = $result->fetch_assoc()) {
                    // Her yorum için yanıtları getir
                    $yanit_sql = "SELECT yy.yanit_id, yy.yanit_metni, yy.tarih, yy.status, k.kullanici_adi, k.kullanici_id 
                                FROM yorum_yanitlari yy 
                                JOIN kullanicilar k ON yy.kullanici_id = k.kullanici_id 
                                WHERE yy.yorum_id = ? AND yy.status = 'approved'
                                ORDER BY yy.tarih ASC";
                    
                    $yanitlar = array();
                    if ($yanit_stmt = $conn->prepare($yanit_sql)) {
                        $yanit_stmt->bind_param("i", $row['yorum_id']);
                        $yanit_stmt->execute();
                        $yanit_result = $yanit_stmt->get_result();
                        
                        while ($yanit_row = $yanit_result->fetch_assoc()) {
                            $yanitlar[] = array(
                                'yanit_id' => $yanit_row['yanit_id'],
                                'kullanici_adi' => $yanit_row['kullanici_adi'],
                                'kullanici_id' => $yanit_row['kullanici_id'],
                                'yanit_metni' => $yanit_row['yanit_metni'],
                                'yanit_tarihi' => date('d.m.Y H:i', strtotime($yanit_row['tarih']))
                            );
                        }
                        $yanit_stmt->close();
                    }

                    $yorumlar[] = array(
                        'yorum_id' => $row['yorum_id'],
                        'kullanici_adi' => $row['kullanici_adi'],
                        'kullanici_id' => $row['kullanici_id'],
                        'yorum_metni' => $row['yorum_metni'],
                        'yorum_tarihi' => date('d.m.Y H:i', strtotime($row['tarih'])),
                        'status' => $row['status'],
                        'yanitlar' => $yanitlar
                    );
                }
                echo json_encode(['success' => true, 'yorumlar' => $yorumlar]);
            } else {
                echo json_encode(['success' => true, 'yorumlar' => []]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Sorgu çalıştırma hatası: ' . $stmt->error]);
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