<?php
// Prevent any output before JSON response
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
    exit;
}

$id = $_POST['thing_id'] ?? '';
$title = $_POST['thing_title'] ?? '';
$image = $_POST['thing_image'] ?? '';
$description = $_POST['thing_description'] ?? '';

if (empty($id) || empty($title) || empty($image) || empty($description)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'All fields are required'
    ]);
    exit;
}

try {
    if (!$conn) {
        throw new Exception("Database connection failed");
    }

    $stmt = $conn->prepare("UPDATE `things to do` SET baslik = ?, mekan_resim = ?, mekan_aciklama = ? WHERE par = ?");
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $conn->error);
    }

    if (!$stmt->bind_param("sssi", $title, $image, $description, $id)) {
        throw new Exception("Failed to bind parameters: " . $stmt->error);
    }
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to execute statement: " . $stmt->error);
    }

    if ($stmt->affected_rows > 0) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Activity updated successfully'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'No changes made or activity not found'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?> 