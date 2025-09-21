<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baths - KonyaGuide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .mall-card {
            transition: transform 0.3s ease;
            margin-bottom: 30px;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .mall-card:hover {
            transform: translateY(-5px);
        }
        .mall-image {
            height: 250px;
            object-fit: cover;
        }
        .card-body {
            padding: 25px;
        }
        .card-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .card-text {
            color: #7f8c8d;
            line-height: 1.6;
        }
        .header-section {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 50px;
        }
        .header-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .header-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container px-5">
            <a class="navbar-brand" href="index.html">KonyaGuide</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">Things to do</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="discoverDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Discover</a>
                        <ul class="dropdown-menu" aria-labelledby="discoverDropdown">
                        <li><a class="dropdown-item" href="shopping-malls.php">Shopping Malls</a></li>
                                    <li><a class="dropdown-item" href="lakes.php">Lakes</a></li>
                                    <li><a class="dropdown-item" href="baths.php">Baths</a></li>
                                    
                                    <li><a class="dropdown-item" href="hospitals.php">Hospitals</a></li>
                                    <li><a class="dropdown-item" href="churches.php">Churches</a></li>
                                    <li><a class="dropdown-item" href="libraries.php">Libraries</a></li>
                                    <li><a class="dropdown-item" href="caves.php">Caves</a></li>
                                    <li><a class="dropdown-item" href="museums.php">Museums</a></li>
                                    <li><a class="dropdown-item" href="bus-terminals.php">Bus Terminals</a></li>
                                    
                                    <li><a class="dropdown-item" href="parks.php">Parks</a></li>
                                    
                                    
                                    
                                    
                                    
                                    <li><a class="dropdown-item" href="mosques.php">Mosques</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="cuisine.html">Cuisine</a></li>
                            <li class="nav-item"><a class="nav-link" href="faq.html">FAQ</a></li>
                            <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                </ul>
                <!-- Login & Register Buttons -->
                <div class="ms-3" id="auth-buttons">
                    <a href="login.html" class="btn btn-success me-2" id="login-btn">Login</a>
                    <a href="register.html" class="btn btn-success" id="register-btn">Register</a>
                </div>
                <!-- Profile & Logout Buttons (hidden by default) -->
                <div class="ms-3 d-none" id="user-buttons">
                    <a href="profile.html" class="btn btn-success me-2" id="profile-btn">Profile</a>
                    <a href="admin-panel.html" class="btn btn-primary me-2 d-none" id="admin-btn">Admin Panel</a>
                    <a href="#" class="btn btn-danger" id="logout-btn">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="header-section text-center">
        <div class="container">
            <h1 class="header-title">Baths</h1>
            <p class="header-subtitle">
            Step into the soothing world of Konya's historic baths and experience centuries-old traditions.</p>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <?php
            $servername = 'localhost';
            $username = 'root';
            $password = '';
            $dbname = 'tanitim_sitesi';

            try {
                $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $stmt = $conn->prepare("SELECT mekan_adi, mekan_resim, mekan_aciklama, mekan_konum FROM mekanlar WHERE kategori = 'baths'");
                $stmt->execute();
                
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo '<div class="col-md-4">
                            <div class="card mall-card">
                                <img src="' . htmlspecialchars($row['mekan_resim']) . '" class="card-img-top mall-image" alt="' . htmlspecialchars($row['mekan_adi']) . '">
                                <div class="card-body">
                                    <h5 class="card-title">' . htmlspecialchars($row['mekan_adi']) . '</h5>
                                    <p class="card-text">' . htmlspecialchars($row['mekan_aciklama']) . '</p>
                                    <div class="location-map mt-3">
                                        <iframe
                                            src="' . htmlspecialchars($row['mekan_konum']) . '"
                                            width="100%"
                                            height="200"
                                            style="border:0; border-radius: 8px;"
                                            allowfullscreen=""
                                            loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade">
                                        </iframe>
                                    </div>
                                </div>
                            </div>
                          </div>';
                }
            } catch(PDOException $e) {
                echo '<div class="col-12 text-center">
                        <div class="alert alert-danger" role="alert">
                            Veritabanı bağlantı hatası: ' . $e->getMessage() . '
                        </div>
                      </div>';
            }
            $conn = null;
            ?>
        </div>
    </div>
    <footer class="bg-dark py-4 mt-auto">
            <div class="container px-5">
                <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                    <div class="col-auto"><div class="small m-0 text-white">Copyright &copy; Your Website 2023</div></div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sayfa yüklendiğinde oturum durumunu kontrol et
        document.addEventListener('DOMContentLoaded', function() {
            updateAuthButtons();
        });

        // Oturum durumuna göre butonları güncelle
        function updateAuthButtons() {
            const isLoggedIn = sessionStorage.getItem('isLoggedIn') === 'true';
            const username = sessionStorage.getItem('username');
            const authButtons = document.getElementById('auth-buttons');
            const userButtons = document.getElementById('user-buttons');
            const adminBtn = document.getElementById('admin-btn');
            
            if (isLoggedIn) {
                authButtons.classList.add('d-none');
                userButtons.classList.remove('d-none');
                // Show admin button only for the specific admin user
                if (username === 'jax') {
                    adminBtn.classList.remove('d-none');
                } else {
                    adminBtn.classList.add('d-none');
                }
            } else {
                authButtons.classList.remove('d-none');
                userButtons.classList.add('d-none');
            }
        }

        // Çıkış işlemi
        document.getElementById('logout-btn').addEventListener('click', function(e) {
            e.preventDefault();
            sessionStorage.removeItem('isLoggedIn');
            sessionStorage.removeItem('username');
            updateAuthButtons();
            window.location.href = 'index.html';
        });
    </script>
</body>
</html>