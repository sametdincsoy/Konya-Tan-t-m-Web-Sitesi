// Update navigation buttons based on login status
function updateNavigationButtons() {
    const userControls = document.querySelector('.ms-3');
    if (!userControls) return;
    
    const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
    
    if (currentUser) {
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

// Handle logout
function handleLogout() {
    sessionStorage.removeItem('currentUser');
    sessionStorage.removeItem('isAdmin');
    window.location.href = 'index.html';
}

// Initialize user controls
document.addEventListener('DOMContentLoaded', () => {
    updateNavigationButtons();
}); 