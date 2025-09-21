<?php
header('Content-Type: application/json');

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'tanitim_sitesi';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get form data
    $current_username = $_POST['current_username'] ?? '';
    $new_username = $_POST['username'] ?? '';
    $new_email = $_POST['email'] ?? '';
    $current_password = $_POST['currentPassword'] ?? '';
    $new_password = $_POST['newPassword'] ?? '';
    
    if (empty($current_username) || empty($new_username) || empty($new_email) || empty($current_password)) {
        throw new Exception('Required fields are missing');
    }
    
    // First verify the current password
    $stmt = $conn->prepare("SELECT sifre FROM kullanicilar WHERE kullanici_adi = :username");
    $stmt->bindParam(':username', $current_username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user || !password_verify($current_password, $user['sifre'])) {
        throw new Exception('Current password is incorrect');
    }
    
    // Check if new username is already taken (if username is being changed)
    if ($new_username !== $current_username) {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM kullanicilar WHERE kullanici_adi = :username");
        $stmt->bindParam(':username', $new_username);
        $stmt->execute();
        if ($stmt->fetchColumn() > 0) {
            throw new Exception('Username is already taken');
        }
    }
    
    // Prepare the update query
    $query = "UPDATE kullanicilar SET kullanici_adi = :new_username, e_posta = :email";
    $params = [
        ':new_username' => $new_username,
        ':email' => $new_email,
        ':current_username' => $current_username
    ];
    
    // If new password is provided, update it
    if (!empty($new_password)) {
        $query .= ", sifre = :new_password";
        $params[':new_password'] = password_hash($new_password, PASSWORD_DEFAULT);
    }
    
    $query .= " WHERE kullanici_adi = :current_username";
    
    // Execute the update
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
    
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn = null;
?> 