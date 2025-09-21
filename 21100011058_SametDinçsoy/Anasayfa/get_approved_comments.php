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

// Get approved comments with user information
$query = "SELECT y.*, k.kullanici_adi, m.mekan_adi 
          FROM yorumlar y 
          JOIN kullanicilar k ON y.kullanici_id = k.kullanici_id 
          JOIN mekanlar m ON y.mekan_id = m.mekan_id 
          WHERE y.onay_durumu = 1 
          ORDER BY y.tarih DESC";
$result = $db->query($query);

if ($result) {
    $comments = [];
    while ($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }
    echo json_encode($comments);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to fetch approved comments']);
}

$db->close();
?> 