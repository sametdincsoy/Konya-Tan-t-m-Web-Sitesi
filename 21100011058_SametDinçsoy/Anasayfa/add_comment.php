<?php
session_start();

if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] !== true) {
    header("Location: login.html");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'], $_POST['mekan_id'])) {
    $servername = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'tanitim_sitesi';

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Get user ID from session
        $kullanici_id = $_SESSION['kullanici_id'];
        $mekan_id = $_POST['mekan_id'];
        $comment = $_POST['comment'];
        
        // Insert comment
        $stmt = $conn->prepare("INSERT INTO yorumlar (mekan_id, kullanici_id, yorum_metni) VALUES (:mekan_id, :kullanici_id, :yorum_metni)");
        $stmt->bindParam(':mekan_id', $mekan_id);
        $stmt->bindParam(':kullanici_id', $kullanici_id);
        $stmt->bindParam(':yorum_metni', $comment);
        $stmt->execute();
        
        // Redirect back to the page
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    } catch(PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
} else {
    header("Location: lakes.php");
    exit;
}