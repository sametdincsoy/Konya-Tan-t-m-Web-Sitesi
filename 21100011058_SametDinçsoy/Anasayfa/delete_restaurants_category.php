<?php
header('Content-Type: application/json');

// Database connection
$db = new mysqli('localhost', 'root', '', 'tanitim_sitesi');

if ($db->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Delete the 'Restaurants' category from kategoriler table
$query = "DELETE FROM kategoriler WHERE kategori_adi = 'Restaurants'";
$result = $db->query($query);

if ($result) {
    echo json_encode(['status' => 'success', 'message' => 'Restaurants category deleted successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to delete restaurants category']);
}

$db->close();
?> 