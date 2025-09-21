<?php
header('Content-Type: application/json');

// Database connection
$db = new mysqli('localhost', 'root', '', 'tanitim_sitesi');

if ($db->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Check if all required fields are present
$required_fields = ['place_name', 'place_category', 'place_image', 'place_description', 'place_location'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
        exit;
    }
}

// Sanitize input
$place_name = $db->real_escape_string($_POST['place_name']);
$place_category = $db->real_escape_string($_POST['place_category']);
$place_image = $db->real_escape_string($_POST['place_image']);
$place_description = $db->real_escape_string($_POST['place_description']);
$place_location = $db->real_escape_string($_POST['place_location']);

// Insert new place into database
$query = "INSERT INTO mekanlar (mekan_adi, kategori, mekan_resim, mekan_aciklama, mekan_konum) 
          VALUES ('$place_name', '$place_category', '$place_image', '$place_description', '$place_location')";

if ($db->query($query)) {
    echo json_encode(['status' => 'success', 'message' => 'Place added successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to add place']);
}

$db->close();
?> 