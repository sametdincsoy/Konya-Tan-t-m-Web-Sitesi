<?php
// Prevent PHP errors from being output as HTML
ini_set('display_errors', 0);
error_reporting(0);

// Set the content type to JSON
header('Content-Type: application/json');

// Function to return JSON error
function returnError($message) {
    echo json_encode(['error' => $message]);
    exit;
}

try {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "tanitim_sitesi";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        returnError('Connection failed: ' . $conn->connect_error);
    }

    // Get username from session storage (passed via POST)
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        returnError('Invalid JSON data received: ' . json_last_error_msg());
    }
    
    $username = $data['username'] ?? '';

    if (empty($username)) {
        returnError('Username is required');
    }

    // Debug: Log the received username
    error_log("Received username: " . $username);

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT e_posta FROM kullanicilar WHERE kullanici_adi = ?");
    if (!$stmt) {
        returnError('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("s", $username);
    if (!$stmt->execute()) {
        returnError('Execute failed: ' . $stmt->error);
    }

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(['email' => $row['e_posta']]);
    } else {
        // Debug: Log that no user was found
        error_log("No user found with username: " . $username);
        returnError('User not found');
    }

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    returnError('Server error: ' . $e->getMessage());
}
?> 