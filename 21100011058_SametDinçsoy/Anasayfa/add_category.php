<?php
header('Content-Type: application/json');

// Check if user is admin
$username = $_POST['username'] ?? '';
if ($username !== 'jax') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Unauthorized access'
    ]);
    exit;
}

$servername = 'localhost';  
$username = 'root';  
$password = '';  
$dbname = 'tanitim_sitesi';

try {
    // Create connection
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get form data
    $kategori_adi = $_POST['category_name'];
    $kategori_aciklama = $_POST['category_description'];
    
    // Create PHP file for the category
    $php_filename = strtolower(str_replace(' ', '_', $kategori_adi)) . '.php';
    $php_content = <<<EOT
<?php
header('Content-Type: application/json');

\$servername = 'localhost';  
\$username = 'root';  
\$password = '';  
\$dbname = 'tanitim_sitesi';

try {
    // Create connection
    \$conn = new PDO("mysql:host=\$servername;dbname=\$dbname", \$username, \$password);
    \$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get places for this category
    \$stmt = \$conn->prepare("SELECT * FROM mekanlar WHERE kategori = :kategori");
    \$stmt->bindParam(':kategori', '{$kategori_adi}');
    \$stmt->execute();
    
    // Fetch all results
    \$results = \$stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'status' => 'success',
        'data' => \$results
    ]);
    
} catch(Exception \$e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => \$e->getMessage()
    ]);
}

\$conn = null;
?>
EOT;
    
    // Save the PHP file
    file_put_contents($php_filename, $php_content);
    
    // Insert category into database
    $stmt = $conn->prepare("INSERT INTO kategoriler (kategori_adi, kategori_aciklama) VALUES (:kategori_adi, :kategori_aciklama)");
    $stmt->bindParam(':kategori_adi', $kategori_adi);
    $stmt->bindParam(':kategori_aciklama', $kategori_aciklama);
    $stmt->execute();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Category added successfully'
    ]);
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

$conn = null;
?> 