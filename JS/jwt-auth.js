/**
 * JWT Token Management for Frontend
 * Handles token storage, API calls, and authentication state
 */

class JWTAuth {
    constructor() {
        this.token = null;
        this.user = null;
        this.apiBase = 'api/auth.php';
        this.init();
    }

    /**
     * Initialize JWT authentication
     */
    init() {
        // Check if user is already authenticated
        this.checkAuthStatus();
        
        // Set up automatic token refresh
        this.setupTokenRefresh();
    }

    /**
     * Check authentication status
     */
    async checkAuthStatus() {
        try {
            const response = await this.apiCall('validate');
            if (response.success) {
                this.user = response.data.user;
                this.updateUI();
                return true;
            }
        } catch (error) {
            console.log('User not authenticated');
        }
        return false;
    }

    /**
     * Login with username and password
     */
    async login(username, password) {
        try {
            const formData = new FormData();
            formData.append('username', username);
            formData.append('password', password);

            const response = await fetch('login.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            
            if (data.success) {
                this.token = data.token;
                this.user = data.user;
                this.updateUI();
                return data;
            } else {
                throw new Error(data.error);
            }
        } catch (error) {
            throw error;
        }
    }

    /**
     * Register new user
     */
    async register(userData) {
        try {
            const formData = new FormData();
            Object.keys(userData).forEach(key => {
                formData.append(key, userData[key]);
            });

            const response = await fetch('signup.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            
            if (data.success) {
                if (data.auto_login) {
                    this.token = data.token;
                    this.user = data.user;
                    this.updateUI();
                }
                return data;
            } else {
                throw new Error(data.error);
            }
        } catch (error) {
            throw error;
        }
    }

    /**
     * Logout user
     */
    async logout() {
        try {
            await this.apiCall('logout', 'POST');
        } catch (error) {
            console.log('Logout error:', error);
        } finally {
            this.token = null;
            this.user = null;
            this.updateUI();
            window.location.href = 'Home.php';
        }
    }

    /**
     * Refresh JWT token
     */
    async refreshToken() {
        try {
            const response = await this.apiCall('refresh', 'POST');
            if (response.success) {
                this.token = response.data.token;
                return true;
            }
        } catch (error) {
            console.log('Token refresh failed:', error);
        }
        return false;
    }

    /**
     * Get current user info
     */
    async getCurrentUser() {
        try {
            const response = await this.apiCall('me');
            if (response.success) {
                this.user = response.data.user;
                return this.user;
            }
        } catch (error) {
            console.log('Failed to get user info:', error);
        }
        return null;
    }

    /**
     * Make authenticated API call
     */
    async apiCall(endpoint, method = 'GET', data = null) {
        const url = `${this.apiBase}?action=${endpoint}`;
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        // Add Authorization header if token exists
        if (this.token) {
            options.headers['Authorization'] = `Bearer ${this.token}`;
        }

        // Add data for POST requests
        if (data && method !== 'GET') {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error || 'API call failed');
        }

        return result;
    }

    /**
     * Make authenticated fetch request to any endpoint
     */
    async authenticatedFetch(url, options = {}) {
        const defaultOptions = {
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest' //web pages to make HTTP requests to servers without reloading the page.
            }
        };

        // Add Authorization header if token exists
        if (this.token) {
            defaultOptions.headers['Authorization'] = `Bearer ${this.token}`;
        }

        // Merge options
        const mergedOptions = {
            ...defaultOptions,
            ...options,
            headers: {
                ...defaultOptions.headers,
                ...options.headers
            }
        };

        const response = await fetch(url, mergedOptions);
        
        // If token expired, try to refresh
        if (response.status === 401) {
            const refreshed = await this.refreshToken();
            if (refreshed) {
                // Retry the request with new token
                mergedOptions.headers['Authorization'] = `Bearer ${this.token}`;
                return await fetch(url, mergedOptions);
            } else {
                // Refresh failed, redirect to login
                this.logout();
                throw new Error('Authentication expired');
            }
        }

        return response;
    }

    /**
     * Setup automatic token refresh
     */
    setupTokenRefresh() {
        // Refresh token every 45 minutes (before 1 hour expiry)
        setInterval(async () => {
            if (this.token) {
                await this.refreshToken();
            }
        }, 45 * 60 * 1000);
    }

    /**
     * Update UI based on authentication state
     */
    updateUI() {
        const loginElements = document.querySelectorAll('.login-only');
        const logoutElements = document.querySelectorAll('.logout-only');
        const userElements = document.querySelectorAll('.user-info');

        if (this.user) {
            // User is logged in
            loginElements.forEach(el => el.style.display = 'none');
            logoutElements.forEach(el => el.style.display = 'block');
            
            // Update user info elements
            userElements.forEach(el => {
                if (el.dataset.field === 'username') el.textContent = this.user.username;
                if (el.dataset.field === 'full_name') el.textContent = this.user.full_name;
                if (el.dataset.field === 'role') el.textContent = this.user.role;
                if (el.dataset.field === 'profile_image' && this.user.profile_image) {
                    el.src = `IMG/profile/${this.user.profile_image}`;
                }
            });

            // Show role-specific elements
            if (this.user.role === 'admin') {
                document.querySelectorAll('.admin-only').forEach(el => el.style.display = 'block');
            }
            if (this.user.role === 'owner') {
                document.querySelectorAll('.owner-only').forEach(el => el.style.display = 'block');
            }
        } else {
            // User is not logged in
            loginElements.forEach(el => el.style.display = 'block');
            logoutElements.forEach(el => el.style.display = 'none');
            document.querySelectorAll('.admin-only, .owner-only').forEach(el => el.style.display = 'none');
        }
    }

    /**
     * Check if user has specific role
     */
    hasRole(role) {
        return this.user && this.user.role === role;
    }

    /**
     * Check if user is admin
     */
    isAdmin() {
        return this.hasRole('admin');
    }

    /**
     * Check if user is owner
     */
    isOwner() {
        return this.hasRole('owner') || this.hasRole('admin');
    }

    /**
     * Check if user is authenticated
     */
    isAuthenticated() {
        return this.user !== null;
    }
}

// Initialize JWT authentication
const jwtAuth = new JWTAuth();

// Make it globally available
window.jwtAuth = jwtAuth;

// Helper functions for easy access
window.login = (username, password) => jwtAuth.login(username, password);
window.logout = () => jwtAuth.logout();
window.register = (userData) => jwtAuth.register(userData);
window.isAuthenticated = () => jwtAuth.isAuthenticated();
window.getCurrentUser = () => jwtAuth.getCurrentUser();
window.hasRole = (role) => jwtAuth.hasRole(role);
window.isAdmin = () => jwtAuth.isAdmin();
window.isOwner = () => jwtAuth.isOwner();
