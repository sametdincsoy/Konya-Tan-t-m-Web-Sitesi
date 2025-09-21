<?php
header('Content-Type: application/json; charset=utf-8');

// Check if user is admin
if (!isset($_POST['username']) || $_POST['username'] !== 'jax') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tanitim_sitesi";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection error']);
    exit;
}

// Get pending comments and replies
$sql = "SELECT y.yorum_id, y.yorum_metni, y.tarih, y.status, k.kullanici_adi, m.mekan_adi, 'comment' as type
        FROM yorumlar y 
        JOIN kullanicilar k ON y.kullanici_id = k.kullanici_id 
        JOIN mekanlar m ON y.mekan_id = m.mekan_id 
        WHERE y.status = 'pending'
        UNION ALL
        SELECT yy.yanit_id as yorum_id, yy.yanit_metni as yorum_metni, yy.tarih, yy.status, k.kullanici_adi, 
               (SELECT mekan_adi FROM mekanlar m JOIN yorumlar y ON m.mekan_id = y.mekan_id WHERE y.yorum_id = yy.yorum_id) as mekan_adi,
               'reply' as type
        FROM yorum_yanitlari yy
        JOIN kullanicilar k ON yy.kullanici_id = k.kullanici_id
        WHERE yy.status = 'pending'
        ORDER BY tarih DESC";

$result = $conn->query($sql);

if ($result) {
    $comments = [];
    while ($row = $result->fetch_assoc()) {
        $comments[] = [
            'yorum_id' => $row['yorum_id'],
            'kullanici_adi' => $row['kullanici_adi'],
            'yorum_metni' => $row['yorum_metni'],
            'yorum_tarihi' => date('d.m.Y H:i', strtotime($row['tarih'])),
            'mekan_adi' => $row['mekan_adi'],
            'type' => $row['type']
        ];
    }
    echo json_encode(['success' => true, 'comments' => $comments]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error fetching comments']);
}

$conn->close();
?> 