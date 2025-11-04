// Login page functionality

// Password toggle function - Must be in global scope for onclick to work
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    if (!input) return;
    
    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = '🙈';
        button.title = 'Hide password';
    } else {
        input.type = 'password';
        button.textContent = '👁️';
        button.title = 'Show password';
    }
}

const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');
const forgotPasswordForm = document.getElementById('forgotPasswordForm');

// Form switching
document.getElementById('showRegister').addEventListener('click', (e) => {
    e.preventDefault();
    loginForm.style.display = 'none';
    registerForm.style.display = 'block';
    forgotPasswordForm.style.display = 'none';
});

document.getElementById('showLogin').addEventListener('click', (e) => {
    e.preventDefault();
    loginForm.style.display = 'block';
    registerForm.style.display = 'none';
    forgotPasswordForm.style.display = 'none';
});

document.getElementById('showForgotPassword').addEventListener('click', (e) => {
    e.preventDefault();
    loginForm.style.display = 'none';
    registerForm.style.display = 'none';
    forgotPasswordForm.style.display = 'block';
});

document.getElementById('backToLogin').addEventListener('click', (e) => {
    e.preventDefault();
    loginForm.style.display = 'block';
    registerForm.style.display = 'none';
    forgotPasswordForm.style.display = 'none';
});

// Login form submission
loginForm.addEventListener('submit', (e) => {
    e.preventDefault();
    
    const username = document.getElementById('loginUsername').value;
    const password = document.getElementById('loginPassword').value;
    
    const result = Auth.login(username, password);
    
    if (result.success) {
        CustomAlert.success('Login successful!');
        setTimeout(() => {
            Auth.redirectToDashboard(result.user.role);
        }, 1500);
    } else {
        CustomAlert.error(result.message);
    }
});

// Registration form submission
registerForm.addEventListener('submit', (e) => {
    e.preventDefault();
    
    const firstName = document.getElementById('regFirstName').value;
    const lastName = document.getElementById('regLastName').value;
    const fullName = `${firstName} ${lastName}`.trim();
    const username = document.getElementById('regUsername').value;
    const email = document.getElementById('regEmail').value;
    const phone = document.getElementById('regPhone').value;
    const dateOfBirth = document.getElementById('regDOB').value;
    const gender = document.getElementById('regGender').value;
    const address = document.getElementById('regAddress').value;
    const password = document.getElementById('regPassword').value;
    const confirmPassword = document.getElementById('regConfirmPassword').value;
    
    // Validation
    if (!firstName || !lastName) {
        CustomAlert.error('Please enter both first name and last name');
        return;
    }
    
    if (password !== confirmPassword) {
        CustomAlert.error('Passwords do not match');
        return;
    }
    
    if (password.length < 6) {
        CustomAlert.error('Password must be at least 6 characters');
        return;
    }
    
    if (!Utils.validateEmail(email)) {
        CustomAlert.error('Please enter a valid email address');
        return;
    }
    
    if (!Utils.validatePhone(phone)) {
        CustomAlert.error('Please enter a valid phone number');
        return;
    }
    
    const userData = {
        firstName,
        lastName,
        fullName,
        username,
        email,
        phone,
        dateOfBirth,
        gender,
        address,
        password
    };
    
    const result = Auth.register(userData);
    
    if (result.success) {
        // Log patient registration activity
        if (typeof logActivity === 'function') {
            logActivity('patient', 'Patient Account Created', `New patient account created for ${userData.fullName} (${userData.email})`);
        }
        
        // Show success alert with redirect callback
        const overlay = document.createElement('div');
        overlay.className = 'custom-alert-overlay';
        overlay.innerHTML = `
            <div class="custom-alert-modal">
                <div class="custom-alert-icon">✅</div>
                <h2 class="custom-alert-title">Success!</h2>
                <p class="custom-alert-message">Account created successfully!\n\nWelcome, ${userData.fullName}!\n\nYou can now log in with your username: ${userData.username}</p>
                <button class="custom-alert-button">OK</button>
            </div>
        `;
        document.body.appendChild(overlay);
        setTimeout(() => overlay.classList.add('active'), 10);
        
        // Handle button click to redirect to login form
        overlay.querySelector('.custom-alert-button').addEventListener('click', () => {
            overlay.classList.remove('active');
            setTimeout(() => {
                overlay.remove();
                registerForm.reset();
                loginForm.style.display = 'block';
                registerForm.style.display = 'none';
                forgotPasswordForm.style.display = 'none';
            }, 300);
        });
    } else {
        CustomAlert.error(result.message || 'Registration failed. Please try again.');
    }
});

// Forgot password form submission
forgotPasswordForm.addEventListener('submit', (e) => {
    e.preventDefault();
    
    const email = document.getElementById('forgotEmail').value;
    
    if (!Utils.validateEmail(email)) {
        Utils.showNotification('Please enter a valid email', 'error');
        return;
    }
    
    const result = Auth.recoverPassword(email);
    
    if (result.success) {
        alert(`Password recovery successful!\n\n${result.message}`);
        Utils.showNotification('Check the alert for your password', 'success');
        forgotPasswordForm.reset();
    } else {
        Utils.showNotification(result.message, 'error');
    }
});

// Check if already logged in
document.addEventListener('DOMContentLoaded', () => {
    const currentUser = Auth.getCurrentUser();
    if (currentUser) {
        Auth.redirectToDashboard(currentUser.role);
    }
});

