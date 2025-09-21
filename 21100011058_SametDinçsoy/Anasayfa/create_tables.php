<?php
$servername = 'localhost';  
$username = 'root';  
$password = '';  
$dbname = 'tanitim_sitesi';

try {
    // Create connection
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create kategoriler table
    $sql = "CREATE TABLE IF NOT EXISTS kategoriler (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kategori_adi VARCHAR(255) NOT NULL,
        kategori_aciklama TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $conn->exec($sql);
    echo "Table 'kategoriler' created successfully<br>";
    
    // Check if mekanlar table exists and has the required columns
    $sql = "SHOW COLUMNS FROM mekanlar LIKE 'kategori'";
    $result = $conn->query($sql);
    
    if ($result->rowCount() == 0) {
        // Add kategori column to mekanlar table if it doesn't exist
        $sql = "ALTER TABLE mekanlar ADD COLUMN kategori VARCHAR(255)";
        $conn->exec($sql);
        echo "Added 'kategori' column to 'mekanlar' table<br>";
    }
    
    echo "Database setup completed successfully";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$conn = null;
?> 