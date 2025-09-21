<?php
header('Content-Type: application/json');

// Database connection
$db = new mysqli('localhost', 'root', '', 'tanitim_sitesi');

if ($db->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Delete all places in the 'restaurants' category
$query = "DELETE FROM mekanlar WHERE kategori = 'restaurants'";
$result = $db->query($query);

if ($result) {
    echo json_encode(['status' => 'success', 'message' => 'Restaurants category places deleted successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to delete restaurants category places']);
}

$db->close();
?> 