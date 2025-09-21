<?php
header('Content-Type: application/json');

// Database connection
$db = new mysqli('localhost', 'root', '', 'tanitim_sitesi');

if ($db->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Check if all required fields are present
$required_fields = ['place_id', 'place_name', 'place_category', 'place_image', 'place_description', 'place_location'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
        exit;
    }
}

// Sanitize input
$place_id = $db->real_escape_string($_POST['place_id']);
$place_name = $db->real_escape_string($_POST['place_name']);
$place_category = $db->real_escape_string($_POST['place_category']);
$place_image = $db->real_escape_string($_POST['place_image']);
$place_description = $db->real_escape_string($_POST['place_description']);
$place_location = $db->real_escape_string($_POST['place_location']);

// Update place in database
$query = "UPDATE mekanlar SET 
          mekan_adi = '$place_name',
          kategori = '$place_category',
          mekan_resim = '$place_image',
          mekan_aciklama = '$place_description',
          mekan_konum = '$place_location'
          WHERE mekan_id = '$place_id'";

if ($db->query($query)) {
    echo json_encode(['status' => 'success', 'message' => 'Place updated successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to update place']);
}

$db->close();
?> 