<?php
// CORS başlıkları ekle
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// OPTIONS isteği için yanıt ver
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Hata raporlamayı etkinleştir
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Hata ayıklama için log dosyası oluştur
$log_file = fopen("login_debug.log", "a");
fwrite($log_file, "Login attempt at " . date("Y-m-d H:i:s") . "\n");

// JSON yanıtı için header ayarla
header('Content-Type: application/json');

// Veritabanı bağlantısı
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tanitim_sitesi";

fwrite($log_file, "Connecting to database: $servername, $username, $dbname\n");

// Veritabanına bağlantı oluşturuluyor
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol et
if ($conn->connect_error) {
    fwrite($log_file, "Database connection error: " . $conn->connect_error . "\n");
    echo json_encode([
        'success' => false,
        'message' => 'Veritabanı bağlantı hatası: ' . $conn->connect_error
    ]);
    fclose($log_file);
    exit();
}

fwrite($log_file, "Database connection successful\n");

// Kullanıcılar tablosunu kontrol et
$table_check = $conn->query("SHOW TABLES LIKE 'kullanicilar'");
if ($table_check->num_rows == 0) {
    fwrite($log_file, "Table 'kullanicilar' does not exist\n");
    echo json_encode([
        'success' => false,
        'message' => 'Kullanıcılar tablosu bulunamadı'
    ]);
    fclose($log_file);
    exit();
}

fwrite($log_file, "Table 'kullanicilar' exists\n");

// Formdan gelen veriler alınıyor
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici_adi = $_POST['kullanici_adi'];
    $sifre = $_POST['sifre'];
    
    fwrite($log_file, "Login attempt with username: $kullanici_adi\n");
    
    // Kullanıcıyı kontrol et
    $sql = "SELECT kullanici_id, sifre FROM kullanicilar WHERE kullanici_adi = ?";
    
    // Sorguyu hazırlamak ve parametre bağlamak
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $kullanici_adi);
        
        // Sorguyu çalıştırma
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                if (password_verify($sifre, $row['sifre'])) {
                    // Şifre doğru, giriş başarılı
                    fwrite($log_file, "Login successful for user: $kullanici_adi\n");
                    echo json_encode([
                        'success' => true,
                        'message' => 'Giriş başarılı',
                        'kullanici_id' => $row['kullanici_id']
                    ]);
                } else {
                    // Şifre yanlış
                    fwrite($log_file, "Login failed: Invalid password\n");
                    echo json_encode([
                        'success' => false,
                        'message' => 'Geçersiz kullanıcı adı veya şifre'
                    ]);
                }
            } else {
                // Kullanıcı bulunamadı
                fwrite($log_file, "Login failed: User not found\n");
                echo json_encode([
                    'success' => false,
                    'message' => 'Geçersiz kullanıcı adı veya şifre'
                ]);
            }
        } else {
            // Sorgu çalıştırma hatası
            fwrite($log_file, "Query execution error: " . $stmt->error . "\n");
            echo json_encode([
                'success' => false,
                'message' => 'Sorgu çalıştırma hatası: ' . $stmt->error
            ]);
        }
        
        // Bağlantıyı kapat
        $stmt->close();
    } else {
        // Sorgu hazırlama hatası
        fwrite($log_file, "Query preparation error: " . $conn->error . "\n");
        echo json_encode([
            'success' => false,
            'message' => 'Sorgu hazırlama hatası: ' . $conn->error
        ]);
    }
} else {
    // POST isteği değilse
    fwrite($log_file, "Invalid request method: " . $_SERVER["REQUEST_METHOD"] . "\n");
    echo json_encode([
        'success' => false,
        'message' => 'Geçersiz istek yöntemi'
    ]);
}

// Veritabanı bağlantısını kapat
$conn->close();
fwrite($log_file, "Database connection closed\n");
fclose($log_file);
?> 