// Kullanıcı giriş durumunu kontrol eden ve navigasyon butonlarını güncelleyen fonksiyon
function updateNavigationButtons() {
    const userControls = document.querySelector('.ms-3');
    const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
    const isAdmin = sessionStorage.getItem('isAdmin') === 'true';
    
    if (currentUser || isAdmin) {
        userControls.innerHTML = `
            <a href="profile.html" class="btn btn-success me-2">Profile</a>
            <a href="#" onclick="handleLogout()" class="btn btn-danger">Logout</a>
        `;
    } else {
        userControls.innerHTML = `
            <a href="login.html" class="btn btn-success me-2">Login</a>
            <a href="register.html" class="btn btn-success">Register</a>
        `;
    }
}

// Çıkış yapma işlemini gerçekleştiren fonksiyon
function handleLogout() {
    sessionStorage.removeItem('currentUser');
    sessionStorage.removeItem('isAdmin');
    window.location.href = 'index.html';
}

// Sayfa yüklendiğinde navigasyon butonlarını güncelle
document.addEventListener('DOMContentLoaded', () => {
    updateNavigationButtons();
}); 