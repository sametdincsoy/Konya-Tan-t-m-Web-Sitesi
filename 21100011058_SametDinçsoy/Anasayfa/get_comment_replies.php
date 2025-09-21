<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'jax') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

// Database connection
$db = new mysqli('localhost', 'root', '', 'tanitim_sitesi');

if ($db->connect_error) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Get comment replies with user information
$query = "SELECT yy.*, k.kullanici_adi 
          FROM yorum_yanitlari yy 
          JOIN kullanicilar k ON yy.kullanici_id = k.kullanici_id 
          ORDER BY yy.tarih DESC";
$result = $db->query($query);

if ($result) {
    $replies = [];
    while ($row = $result->fetch_assoc()) {
        $replies[] = $row;
    }
    echo json_encode($replies);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to fetch comment replies']);
}

$db->close();
?> 