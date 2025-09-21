<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - KonyaGuide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .container {
            flex: 1 0 auto;
        }
        footer {
            flex-shrink: 0;
        }
        .mekan-detay {
            margin-top: 30px;
            padding: 30px;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            background-color: white;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        }
        .mekan-resim {
            max-width: 100%;
            height: auto;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
        }
        .konum-container {
            margin-top: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 10px;
        }
        .konum-container iframe {
            width: 100%;
            height: 400px;
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
        }
        .page-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #3498db;
            display: inline-block;
        }
        .form-label {
            font-weight: 500;
            color: #2c3e50;
        }
        .form-select {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 10px;
            transition: all 0.3s ease;
        }
        .form-select:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        .mekan-baslik {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .mekan-aciklama {
            color: #34495e;
            line-height: 1.8;
            font-size: 1.1rem;
        }
        .konum-baslik {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }
        .select-container {
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        .yorum-container {
            margin-top: 30px;
            padding: 20px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        }
        .yorum-form {
            margin-bottom: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 10px;
        }
        .yorum-listesi {
            margin-top: 20px;
        }
        .yorum-item {
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            background-color: #fff;
        }
        .yorum-baslik {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .yorum-kullanici {
            font-weight: 600;
            color: #2c3e50;
        }
        .yorum-tarih {
            color: #6c757d;
            font-size: 0.9rem;
        }
        .yorum-metin {
            color: #34495e;
            line-height: 1.6;
        }
        .login-alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
            color: #856404;
        }
        .yanit-container {
            margin-left: 30px;
            margin-top: 15px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        .yanit-form {
            margin-top: 10px;
            display: none;
        }
        .yanit-btn {
            color: #3498db;
            cursor: pointer;
            font-size: 0.9rem;
            margin-top: 5px;
            display: inline-block;
        }
        .yanit-btn:hover {
            text-decoration: underline;
        }
        .yanit-item {
            padding: 10px;
            margin-top: 10px;
            border-left: 3px solid #3498db;
            background-color: #fff;
            border-radius: 0 8px 8px 0;
        }
    </style>
</head>
<body>
    <!-- Navigation-->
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

    <div class="container mt-5 mb-5">
        <h2 class="page-title">
        Places of Konya</h2>
        
        <div class="select-container">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="kategori" class="form-label">Kategori Seçin:</label>
                        <select class="form-select" id="kategori" name="kategori">
                            <option value="">Kategori Seçin</option>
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

                            $sql = "SELECT DISTINCT kategori FROM mekanlar ORDER BY kategori";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['kategori'] . "'>" . ucfirst(str_replace('_', ' ', $row['kategori'])) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="mekan" class="form-label">Mekan Seçin:</label>
                        <select class="form-select" id="mekan" name="mekan" disabled>
                            <option value="">Önce Kategori Seçin</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div id="mekanDetay" class="mekan-detay" style="display: none;">
            <div class="row">
                <div class="col-md-6">
                    <img id="mekanResim" src="" alt="Mekan Resmi" class="mekan-resim">
                </div>
                <div class="col-md-6">
                    <h3 id="mekanAdi" class="mekan-baslik"></h3>
                    <p id="mekanAciklama" class="mekan-aciklama"></p>
                </div>
            </div>
            <div class="konum-container">
                <h4 class="konum-baslik">Konum</h4>
                <div id="mekanKonum"></div>
            </div>

            <!-- Yorum Bölümü -->
            <div class="yorum-container">
                <h4 class="konum-baslik">Yorumlar</h4>
                
                <!-- Yorum Formu (Giriş yapmış kullanıcılar için) -->
                <div id="yorumFormContainer" class="yorum-form" style="display: none;">
                    <form id="yorumForm">
                        <div class="mb-3">
                            <label for="yorumMetni" class="form-label">Yorumunuz:</label>
                            <textarea class="form-control" id="yorumMetni" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Yorum Yap</button>
                    </form>
                </div>

                <!-- Giriş yapmamış kullanıcılar için uyarı -->
                <div id="loginAlert" class="login-alert" style="display: none;">
                    Yorum yapabilmek için lütfen <a href="login.html">giriş yapın</a> veya <a href="register.html">kayıt olun</a>.
                </div>

                <!-- Yorum Listesi -->
                <div id="yorumListesi" class="yorum-listesi">
                    <!-- Yorumlar AJAX ile buraya yüklenecek -->
                </div>
            </div>
        </div>
    </div>

    <!-- Footer-->
    <footer class="bg-dark py-4">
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            let currentMekanId = null;

            $('#kategori').change(function() {
                var kategori = $(this).val();
                if(kategori) {
                    $.ajax({
                        url: 'get_mekanlar.php',
                        type: 'POST',
                        data: {kategori: kategori},
                        success: function(response) {
                            $('#mekan').html(response);
                            $('#mekan').prop('disabled', false);
                            $('#mekanDetay').hide();
                        }
                    });
                } else {
                    $('#mekan').html('<option value="">Önce Kategori Seçin</option>');
                    $('#mekan').prop('disabled', true);
                    $('#mekanDetay').hide();
                }
            });

            $('#mekan').change(function() {
                var mekanId = $(this).val();
                currentMekanId = mekanId;
                if(mekanId) {
                    $.ajax({
                        url: 'get_mekan_detay.php',
                        type: 'POST',
                        data: {mekan_id: mekanId},
                        success: function(response) {
                            var data = JSON.parse(response);
                            $('#mekanResim').attr('src', data.mekan_resim);
                            $('#mekanAdi').text(data.mekan_adi);
                            $('#mekanAciklama').text(data.mekan_aciklama);
                            $('#mekanKonum').html('<iframe src="' + data.mekan_konum + '" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>');
                            $('#mekanDetay').show();
                            
                            // Yorum formunu ve yorumları güncelle
                            updateAuthButtons();
                            loadYorumlar(mekanId);
                        }
                    });
                } else {
                    $('#mekanDetay').hide();
                }
            });

            // Sayfa yüklendiğinde oturum durumunu kontrol et
            $(document).ready(function() {
                updateAuthButtons();
            });

            // Oturum durumuna göre butonları güncelle
            function updateAuthButtons() {
                const isLoggedIn = sessionStorage.getItem('isLoggedIn') === 'true';
                const username = sessionStorage.getItem('username');
                const authButtons = document.getElementById('auth-buttons');
                const userButtons = document.getElementById('user-buttons');
                const adminBtn = document.getElementById('admin-btn');
                const yorumFormContainer = document.getElementById('yorumFormContainer');
                const loginAlert = document.getElementById('loginAlert');
                
                if (isLoggedIn) {
                    authButtons.classList.add('d-none');
                    userButtons.classList.remove('d-none');
                    if (username === 'jax') {
                        adminBtn.classList.remove('d-none');
                    } else {
                        adminBtn.classList.add('d-none');
                    }
                    // Show comment form for logged in users
                    if (yorumFormContainer) yorumFormContainer.style.display = 'block';
                    if (loginAlert) loginAlert.style.display = 'none';
                } else {
                    authButtons.classList.remove('d-none');
                    userButtons.classList.add('d-none');
                    // Hide comment form for non-logged in users
                    if (yorumFormContainer) yorumFormContainer.style.display = 'none';
                    if (loginAlert) loginAlert.style.display = 'block';
                }
            }

            // Yorum formu gönderimi
            $('#yorumForm').submit(function(e) {
                e.preventDefault();
                if (!currentMekanId) return;

                const yorumMetni = $('#yorumMetni').val();
                const isLoggedIn = sessionStorage.getItem('isLoggedIn') === 'true';
                const kullaniciId = sessionStorage.getItem('kullaniciId');

                if (!isLoggedIn || !kullaniciId) {
                    alert('Yorum yapabilmek için giriş yapmalısınız!');
                    window.location.href = 'login.html';
                    return;
                }

                $.ajax({
                    url: 'yorum_ekle.php',
                    type: 'POST',
                    data: {
                        mekan_id: currentMekanId,
                        kullanici_id: kullaniciId,
                        yorum_metni: yorumMetni
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#yorumMetni').val('');
                            alert('Your comment is awaiting admin approval.');
                            loadYorumlar(currentMekanId);
                        } else {
                            alert('Yorum eklenirken bir hata oluştu!');
                        }
                    },
                    error: function() {
                        alert('Yorum eklenirken bir hata oluştu!');
                    }
                });
            });

            // Yorumları yükleme fonksiyonu
            function loadYorumlar(mekanId) {
                $.ajax({
                    url: 'get_yorumlar.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { mekan_id: mekanId },
                    success: function(data) {
                        try {
                            console.log('Yorumlar yanıtı:', data); // Debug için
                            let html = '';
                            
                            if (data.success && data.yorumlar && data.yorumlar.length > 0) {
                                data.yorumlar.forEach(function(yorum) {
                                    let yanitlarHtml = '';
                                    if (yorum.yanitlar && yorum.yanitlar.length > 0) {
                                        yorum.yanitlar.forEach(function(yanit) {
                                            yanitlarHtml += `
                                                <div class="yanit-item">
                                                    <div class="yorum-baslik">
                                                        <span class="yorum-kullanici">${yanit.kullanici_adi}</span>
                                                        <span class="yorum-tarih">${yanit.yanit_tarihi}</span>
                                                    </div>
                                                    <div class="yorum-metin">${yanit.yanit_metni}</div>
                                                </div>
                                            `;
                                        });
                                    }

                                    html += `
                                        <div class="yorum-item">
                                            <div class="yorum-baslik">
                                                <span class="yorum-kullanici">${yorum.kullanici_adi}</span>
                                                <span class="yorum-tarih">${yorum.yorum_tarihi}</span>
                                            </div>
                                            <div class="yorum-metin">${yorum.yorum_metni}</div>
                                            <div class="yanit-container">
                                                <div class="yanitlar">
                                                    ${yanitlarHtml}
                                                </div>
                                                <div class="yanit-form" id="yanitForm_${yorum.yorum_id}">
                                                    <textarea class="form-control mb-2" rows="2" placeholder="Yanıtınızı yazın..."></textarea>
                                                    <button class="btn btn-sm btn-primary yanit-gonder" data-yorum-id="${yorum.yorum_id}">Yanıt Gönder</button>
                                                </div>
                                                <div class="yanit-btn" onclick="toggleYanitForm(${yorum.yorum_id})">Yanıtla</div>
                                            </div>
                                        </div>
                                    `;
                                });
                            } else {
                                html = '<div class="alert alert-info">Henüz yorum yapılmamış. İlk yorumu siz yapın!</div>';
                            }
                            
                            $('#yorumListesi').html(html);
                        } catch (e) {
                            console.error('Error:', e);
                            $('#yorumListesi').html('<div class="alert alert-danger">Yorumlar yüklenirken bir hata oluştu.</div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX error:', error);
                        console.error('Status:', status);
                        console.error('Response:', xhr.responseText);
                        $('#yorumListesi').html('<div class="alert alert-danger">Yorumlar yüklenirken bir hata oluştu.</div>');
                    }
                });
            }

            // Çıkış işlemi
            document.getElementById('logout-btn').addEventListener('click', function(e) {
                e.preventDefault();
                sessionStorage.removeItem('isLoggedIn');
                sessionStorage.removeItem('username');
                updateAuthButtons();
                window.location.href = 'index.html';
            });

            // Yanıt formunu göster/gizle
            window.toggleYanitForm = function(yorumId) {
                const isLoggedIn = sessionStorage.getItem('isLoggedIn') === 'true';
                if (!isLoggedIn) {
                    alert('Yanıt verebilmek için giriş yapmalısınız!');
                    window.location.href = 'login.html';
                    return;
                }
                $(`#yanitForm_${yorumId}`).slideToggle();
            };

            // Yanıt gönderme işlemi
            $(document).on('click', '.yanit-gonder', function() {
                const yorumId = $(this).data('yorum-id');
                const yanitMetni = $(`#yanitForm_${yorumId} textarea`).val();
                const kullaniciId = sessionStorage.getItem('kullaniciId');

                if (!yanitMetni.trim()) {
                    alert('Lütfen bir yanıt yazın!');
                    return;
                }

                $.ajax({
                    url: 'yorum_yanit_ekle.php',
                    type: 'POST',
                    data: {
                        yorum_id: yorumId,
                        kullanici_id: kullaniciId,
                        yanit_metni: yanitMetni
                    },
                    success: function(response) {
                        if (response.success) {
                            $(`#yanitForm_${yorumId} textarea`).val('');
                            $(`#yanitForm_${yorumId}`).slideUp();
                            alert('Your reply is awaiting admin approval.');
                            loadYorumlar(currentMekanId);
                        } else {
                            alert('Yanıt eklenirken bir hata oluştu!');
                        }
                    },
                    error: function() {
                        alert('Yanıt eklenirken bir hata oluştu!');
                    }
                });
            });
        });
    </script>
</body>
</html> 