<!DOCTYPE html>
<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tanitim_sitesi";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to get all things to do
function getAllThingsToDo($conn) {
    $sql = "SELECT baslik, mekan_resim, mekan_aciklama FROM `things to do`";
    return $conn->query($sql);
}

// Function to get things to do with limit
function getThingsToDoWithLimit($conn, $offset, $limit) {
    $sql = "SELECT baslik FROM `things to do` LIMIT ?, ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $offset, $limit);
    $stmt->execute();
    return $stmt->get_result();
}

// Get all things to do for main content
$result = getAllThingsToDo($conn);
?>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Comprehensive guide to Konya, Turkey - attractions, activities, cuisine and travel tips" />
        <meta name="author" content="" />
        <title>KonyaGuide - Discover the Heart of Turkey</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
        <style>
            :root {
                --primary-color: #2c3e50;
                --secondary-color: #e74c3c;
                --light-color: #ecf0f1;
                --dark-color: #2c3e50;
                --accent-color: #3498db;
            }
            
            body {
                font-family: 'Roboto', sans-serif;
                color: #333;
                line-height: 1.6;
            }
            
            h1, h2, h3, h4, h5, h6 {
                font-family: 'Playfair Display', serif;
                color: var(--dark-color);
            }
            
            .navbar {
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            
            .navbar-brand {
                font-family: 'Playfair Display', serif;
                font-weight: 700;
                font-size: 1.5rem;
            }
            
            .section-header {
                position: relative;
                margin-bottom: 2rem;
                padding-bottom: 0.5rem;
            }
            
            .section-header:after {
                content: "";
                position: absolute;
                bottom: 0;
                left: 0;
                width: 80px;
                height: 3px;
                background: var(--secondary-color);
            }
            
            .list-group-item a {
                color: var(--dark-color);
                text-decoration: none;
                transition: all 0.3s ease;
            }
            
            .list-group-item a:hover {
                color: var(--secondary-color);
                padding-left: 5px;
            }
            
            .img-fluid {
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                margin: 20px 0;
                transition: transform 0.3s ease;
            }
            
            .img-fluid:hover {
                transform: scale(1.02);
            }
            
            .content-section {
                padding: 2rem 0;
                border-bottom: 1px solid #eee;
            }
            
            .content-section:last-child {
                border-bottom: none;
            }
            
            .toc-container {
                background: #f8f9fa;
                border-radius: 8px;
                padding: 2rem;
                box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            }
            
            footer {
                box-shadow: 0 -5px 15px rgba(0,0,0,0.1);
            }
            
            @media (max-width: 768px) {
                .section-header:after {
                    width: 50px;
                }
            }
        </style>
    </head>
    <body class="d-flex flex-column">
        <main class="flex-shrink-0">
            <!-- Navigation-->
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
                <div class="container px-5">
                    <a class="navbar-brand" href="index.html">KonyaGuide</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                            <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                            <li class="nav-item"><a class="nav-link active" href="about.php">Things to do</a></li>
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
            
            <!-- Hero Section -->
            <header class="py-5 mt-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://www.novo-monde.com/app/uploads/2019/06/mosque-turquie-768x618.jpg') center/cover no-repeat;">
                <div class="container px-5">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 col-xxl-6">
                            <div class="text-center my-5">
                                <h1 class="fw-bolder text-white mb-3">Things to Do in Konya</h1>
                                <p class="lead fw-normal text-white mb-4">Discover the cultural and historical treasures of this ancient Turkish city</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Table of Contents Section -->
            <section class="py-5 bg-light">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-10">
                            <div class="toc-container">
                                <h2 class="section-header">Explore Konya's Highlights</h2>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-flush">
                                            <?php
                                            $result_toc1 = getThingsToDoWithLimit($conn, 0, 7);
                                            $counter = 1;
                                            if ($result_toc1->num_rows > 0) {
                                                while($row = $result_toc1->fetch_assoc()) {
                                                    echo '<li class="list-group-item"><i class="bi bi-arrow-right-circle me-2"></i><a href="#section-' . $counter . '">' . htmlspecialchars($row['baslik']) . '</a></li>';
                                                    $counter++;
                                                }
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-flush">
                                            <?php
                                            $result_toc2 = getThingsToDoWithLimit($conn, 7, 7);
                                            if ($result_toc2->num_rows > 0) {
                                                while($row = $result_toc2->fetch_assoc()) {
                                                    echo '<li class="list-group-item"><i class="bi bi-arrow-right-circle me-2"></i><a href="#section-' . $counter . '">' . htmlspecialchars($row['baslik']) . '</a></li>';
                                                    $counter++;
                                                }
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Content Sections -->
            <section class="py-5">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-10">
                            <?php
                            if ($result->num_rows > 0) {
                                $counter = 1;
                                while($row = $result->fetch_assoc()) {
                                    $section_id = 'section-' . $counter;
                                    echo '<div id="' . $section_id . '" class="content-section">';
                                    echo '<h2 class="section-header">' . htmlspecialchars($row['baslik']) . '</h2>';
                                    if (!empty($row['mekan_resim'])) {
                                        echo '<img src="' . htmlspecialchars($row['mekan_resim']) . '" class="img-fluid" alt="' . htmlspecialchars($row['baslik']) . '">';
                                    }
                                    echo '<p>' . nl2br(htmlspecialchars($row['mekan_aciklama'])) . '</p>';
                                    echo '</div>';
                                    $counter++;
                                }
                            } else {
                                echo '<p>No things to do found.</p>';
                            }
                            // Close the connection at the very end
                            $conn->close();
                            ?>
                        </div>
                    </div>
                </div>
            </section>
        </main>
        
        <!-- Footer-->
        <footer class="bg-dark py-4 mt-auto">
            <div class="container px-5">
                <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                    <div class="col-auto"><div class="small m-0 text-white">Copyright &copy; KonyaGuide 2023</div></div>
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
        <!-- Auth Script -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                updateAuthButtons();
            });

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