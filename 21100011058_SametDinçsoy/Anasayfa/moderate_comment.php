<?php
header('Content-Type: application/json; charset=utf-8');

// Check if user is admin
if (!isset($_POST['username']) || $_POST['username'] !== 'jax') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Validate request method and parameters
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['comment_id']) || !isset($_POST['status']) || !isset($_POST['type'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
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

$comment_id = intval($_POST['comment_id']);
$status = $_POST['status'];
$type = $_POST['type'];

// Validate status
if (!in_array($status, ['approved', 'rejected'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

// Update comment or reply status
$table = $type === 'reply' ? 'yorum_yanitlari' : 'yorumlar';
$id_field = $type === 'reply' ? 'yanit_id' : 'yorum_id';

$sql = "UPDATE $table SET status = ? WHERE $id_field = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $comment_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => ucfirst($type) . ' status updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error updating ' . $type . ' status']);
}

$stmt->close();
$conn->close();
?> 