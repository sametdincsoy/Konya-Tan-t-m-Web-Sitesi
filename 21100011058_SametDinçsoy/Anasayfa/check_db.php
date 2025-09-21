<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db_connection.php';

try {
    // Check database connection
    if (!$conn) {
        throw new Exception("Database connection failed");
    }
    echo "Database connection successful<br>";

    // Check if table exists
    $result = $conn->query("SHOW TABLES LIKE 'things to do'");
    if ($result->num_rows == 0) {
        // Create table if it doesn't exist
        $sql = "CREATE TABLE `things to do` (
            par INT AUTO_INCREMENT PRIMARY KEY,
            baslik VARCHAR(100) NOT NULL,
            mekan_resim VARCHAR(800) NOT NULL,
            mekan_aciklama VARCHAR(2000) NOT NULL
        )";
        
        if ($conn->query($sql)) {
            echo "Table 'things to do' created successfully<br>";
        } else {
            throw new Exception("Error creating table: " . $conn->error);
        }
    } else {
        echo "Table 'things to do' exists<br>";
    }

    // Check table structure
    $result = $conn->query("DESCRIBE `things to do`");
    echo "Table structure:<br>";
    while ($row = $result->fetch_assoc()) {
        echo "Field: " . $row['Field'] . " - Type: " . $row['Type'] . "<br>";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?> 