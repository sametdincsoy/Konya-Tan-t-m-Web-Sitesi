<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tanitim_sitesi";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

if(isset($_POST['mekan_id'])) {
    $mekan_id = $_POST['mekan_id'];
    
    $sql = "SELECT mekan_adi, mekan_aciklama, mekan_resim, mekan_konum FROM mekanlar WHERE mekan_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $mekan_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $response = array(
            'mekan_adi' => $row['mekan_adi'],
            'mekan_aciklama' => $row['mekan_aciklama'],
            'mekan_resim' => $row['mekan_resim'],
            'mekan_konum' => $row['mekan_konum']
        );
        echo json_encode($response);
    }
    
    $stmt->close();
}

$conn->close();
?> 