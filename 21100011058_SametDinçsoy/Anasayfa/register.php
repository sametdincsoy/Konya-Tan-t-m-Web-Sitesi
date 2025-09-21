<?php
// Veritabanı bağlantısı
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tanitim_sitesi";

// Veritabanına bağlantı oluşturuluyor
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol et
if ($conn->connect_error) {
    die("Bağlantı başarısız: " . $conn->connect_error);
}

// Formdan gelen veriler alınıyor
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici_adi = $_POST['kullanici_adi'];
    $e_posta = $_POST['e_posta'];
    $sifre = password_hash($_POST['sifre'], PASSWORD_DEFAULT); // Şifreyi hashle

    // SQL sorgusu hazırlama
    $sql = "INSERT INTO kullanicilar (kullanici_adi, e_posta, sifre) VALUES (?, ?, ?)";

    // Sorguyu hazırlamak ve parametre bağlamak
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sss", $kullanici_adi, $e_posta, $sifre);

        // Sorguyu çalıştırma
        if ($stmt->execute()) {
            // Kayıt başarılı, login.html sayfasına yönlendirme
            header("Location: login.html");
            exit();
        } else {
            echo "Hata: " . $stmt->error;
        }

        // Bağlantıyı kapat
        $stmt->close();
    } else {
        echo "Sorgu hazırlama hatası: " . $conn->error;
    }
}

// Veritabanı bağlantısını kapat
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Register for KonyaGuide" />
    <meta name="author" content="" />
    <title>Register - KonyaGuide</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column">
    <main class="flex-shrink-0">
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container px-5">
                <a class="navbar-brand" href="index.html">KonyaGuide</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.html">Things to do</a></li>
                        <li class="nav-item"><a class="nav-link" href="discover.html">Discover</a></li>
                        <li class="nav-item"><a class="nav-link" href="cuisine.html">Cuisine</a></li>
                            <li class="nav-item"><a class="nav-link" href="faq.html">FAQ</a></li>
                            <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    </ul>
                    <!-- Login & Register Buttons -->
                    <div class="ms-3">
                        <a href="login.html" class="btn btn-success me-2">Login</a>
                        <a href="register.html" class="btn btn-success">Register</a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Register Form -->
        <div class="container px-5 my-5">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card shadow-lg border-0 rounded-lg">
                        <div class="card-header">
                            <h3 class="text-center font-weight-light my-4">Create Account</h3>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($message)): ?>
                            <div class="alert alert-<?php echo $messageType; ?>" role="alert">
                                <?php echo $message; ?>
                            </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="register.php">
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="username" name="kullanici_adi" type="text" placeholder="Username" required />
                                    <label for="username">Username</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="email" name="e_posta" type="email" placeholder="Email" required />
                                    <label for="email">Email</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="password" name="sifre" type="password" placeholder="Password" required />
                                    <label for="password">Password</label>
                                </div>
                                <div class="d-flex align-items-center justify-content-center mt-4 mb-0">
                                    <button type="submit" class="btn btn-success">Create Account</button>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer text-center py-3">
                            <div class="small">
                                <a href="login.html">Have an account? Go to login</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer-->
    <footer class="bg-dark py-4 mt-auto">
        <div class="container px-5">
            <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                <div class="col-auto"><div class="small m-0 text-white">Copyright &copy; KonyaGuide 2024</div></div>
                <div class="col-auto">
                    <a class="link-light small" href="#!">Privacy</a>
                    <span class="text-white mx-1">&middot;</span>
                    <a class="link-light small" href="#!">Terms</a>
                    <span class="text-white mx-1">&middot;</span>
                    <a class="link-light small" href="#!">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/scripts.js"></script>
</body>
</html>
