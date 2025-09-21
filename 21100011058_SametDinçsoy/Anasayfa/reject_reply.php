<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'jax') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

// Check if reply_id is provided
if (!isset($_POST['reply_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Reply ID is required']);
    exit;
}

$reply_id = intval($_POST['reply_id']);

// Database connection
$db = new mysqli('localhost', 'root', '', 'tanitim_sitesi');

if ($db->connect_error) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Delete the rejected reply
$query = "DELETE FROM yorum_yanitlari WHERE yanit_id = $reply_id";
$result = $db->query($query);

if ($result) {
    echo json_encode(['status' => 'success', 'message' => 'Reply rejected and deleted successfully']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to reject reply']);
}

$db->close();
?> 