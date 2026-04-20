// Authentication Management

// User storage key
const USERS_KEY = 'carbon_tracker_users';
const CURRENT_USER_KEY = 'carbon_tracker_current_user';

// Initialize users in localStorage if not exists
function initUsers() {
    if (!localStorage.getItem(USERS_KEY)) {
        const defaultUsers = [
            {
                id: '1',
                name: 'Demo User',
                email: 'demo@example.com',
                password: 'password123',
                createdAt: new Date().toISOString()
            }
        ];
        localStorage.setItem(USERS_KEY, JSON.stringify(defaultUsers));
    }
}

// Get all users
function getUsers() {
    return JSON.parse(localStorage.getItem(USERS_KEY) || '[]');
}

// Save users
function saveUsers(users) {
    localStorage.setItem(USERS_KEY, JSON.stringify(users));
}

// Get current logged in user
function getCurrentUser() {
    const userJson = localStorage.getItem(CURRENT_USER_KEY);
    return userJson ? JSON.parse(userJson) : null;
}

// Set current user
function setCurrentUser(user) {
    if (user) {
        localStorage.setItem(CURRENT_USER_KEY, JSON.stringify(user));
    } else {
        localStorage.removeItem(CURRENT_USER_KEY);
    }
}

// Check if user is logged in
function isLoggedIn() {
    return getCurrentUser() !== null;
}

// Login function
function login(email, password) {
    const users = getUsers();
    const user = users.find(u => u.email === email && u.password === password);
    
    if (user) {
        const { password, ...userWithoutPassword } = user;
        setCurrentUser(userWithoutPassword);
        return { success: true, user: userWithoutPassword };
    }
    return { success: false, error: 'Invalid email or password' };
}

// Signup function
function signup(name, email, password, confirmPassword) {
    // Validation
    if (!name || !email || !password || !confirmPassword) {
        return { success: false, error: 'Please fill in all fields' };
    }
    
    if (password !== confirmPassword) {
        return { success: false, error: 'Passwords do not match' };
    }
    
    if (password.length < 6) {
        return { success: false, error: 'Password must be at least 6 characters' };
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        return { success: false, error: 'Please enter a valid email address' };
    }
    
    const users = getUsers();
    if (users.find(u => u.email === email)) {
        return { success: false, error: 'Email already registered. Please login.' };
    }
    
    // Create new user
    const newUser = {
        id: Date.now().toString(),
        name: name,
        email: email,
        password: password,
        createdAt: new Date().toISOString()
    };
    
    users.push(newUser);
    saveUsers(users);
    
    // Auto login after signup
    const { password: _, ...userWithoutPassword } = newUser;
    setCurrentUser(userWithoutPassword);
    
    return { success: true, user: userWithoutPassword };
}

// Logout function
function logout() {
    setCurrentUser(null);
    // Clear any user-specific data if needed
    return { success: true };
}

// Update UI based on login state
function updateAuthUI() {
    const user = getCurrentUser();
    const authLinks = document.getElementById('auth-links');
    const userInfo = document.getElementById('user-info');
    const userNameSpan = document.getElementById('user-name');
    
    if (user) {
        if (authLinks) authLinks.style.display = 'none';
        if (userInfo) {
            userInfo.style.display = 'flex';
            if (userNameSpan) userNameSpan.textContent = user.name;
        }
    } else {
        if (authLinks) authLinks.style.display = 'flex';
        if (userInfo) userInfo.style.display = 'none';
    }
}

// Initialize auth on page load
document.addEventListener('DOMContentLoaded', function() {
    initUsers();
    updateAuthUI();
    
    // Mobile menu toggle
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const navLinks = document.querySelector('.nav-links');
    if (mobileBtn && navLinks) {
        mobileBtn.addEventListener('click', function() {
            navLinks.classList.toggle('show');
        });
    }
    
    // Login form handler
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            const errorDiv = document.getElementById('login-error');
            
            const result = login(email, password);
            
            if (result.success) {
                window.location.href = 'dashboard.html';
            } else {
                if (errorDiv) {
                    errorDiv.textContent = result.error;
                    errorDiv.style.display = 'flex';
                    setTimeout(() => {
                        errorDiv.style.display = 'none';
                    }, 3000);
                }
            }
        });
    }
    
    // Signup form handler
    const signupForm = document.getElementById('signup-form');
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('signup-name').value;
            const email = document.getElementById('signup-email').value;
            const password = document.getElementById('signup-password').value;
            const confirm = document.getElementById('signup-confirm').value;
            const terms = document.getElementById('terms');
            const errorDiv = document.getElementById('signup-error');
            const successDiv = document.getElementById('signup-success');
            
            if (!terms || !terms.checked) {
                if (errorDiv) {
                    errorDiv.textContent = 'Please accept the Terms of Service';
                    errorDiv.style.display = 'flex';
                    setTimeout(() => errorDiv.style.display = 'none', 3000);
                }
                return;
            }
            
            const result = signup(name, email, password, confirm);
            
            if (result.success) {
                if (successDiv) {
                    successDiv.textContent = 'Account created successfully! Redirecting...';
                    successDiv.style.display = 'flex';
                }
                setTimeout(() => {
                    window.location.href = 'dashboard.html';
                }, 1500);
            } else {
                if (errorDiv) {
                    errorDiv.textContent = result.error;
                    errorDiv.style.display = 'flex';
                    setTimeout(() => errorDiv.style.display = 'none', 3000);
                }
            }
        });
    }
    
    // Logout button handler
    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            logout();
            window.location.href = 'index.html';
        });
    }
    
    // Protect pages that require login
    const protectedPages = ['dashboard.html', 'track.html', 'reports.html'];
    const currentPage = window.location.pathname.split('/').pop();
    
    if (protectedPages.includes(currentPage) && !isLoggedIn()) {
        window.location.href = 'login.html';
    }
});