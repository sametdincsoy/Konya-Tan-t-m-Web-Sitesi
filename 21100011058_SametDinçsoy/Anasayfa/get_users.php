<?php
// Set the content type to JSON
header('Content-Type: application/json');

// Database connection
$db = new mysqli('localhost', 'root', '', 'tanitim_sitesi');

if ($db->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Check for admin access (assuming 'jax' is the admin username)
$username = isset($_SERVER['HTTP_X_USERNAME']) ? $_SERVER['HTTP_X_USERNAME'] : '';

if ($username !== 'jax') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

// Fetch users from database, excluding the admin user itself
$query = "SELECT kullanici_id, kullanici_adi, e_posta FROM kullanicilar WHERE kullanici_adi != 'jax'";
$result = $db->query($query);

if (!$result) {
    // Include database error in the response
    echo json_encode(['status' => 'error', 'message' => 'Failed to fetch users: ' . $db->error]);
    exit;
}

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode([
    'status' => 'success',
    'data' => $users
]);

$db->close();
?> 