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

if(isset($_POST['kategori'])) {
    $kategori = $_POST['kategori'];
    
    $sql = "SELECT mekan_id, mekan_adi FROM mekanlar WHERE kategori = ? ORDER BY mekan_adi";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kategori);
    $stmt->execute();
    $result = $stmt->get_result();
    
    echo '<option value="">Mekan Seçin</option>';
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<option value='" . $row['mekan_id'] . "'>" . $row['mekan_adi'] . "</option>";
        }
    }
    
    $stmt->close();
}

$conn->close();
?> 