<?php
/**
 * JWT Authentication Middleware
 * Use this to protect routes that require authentication
 */

require_once __DIR__ . '/jwt_config.php';
require_once __DIR__ . '/../SQL/db_connect.php';

/**
 * JWT Authentication Middleware
 * Call this function at the beginning of protected pages
 */
function requireJWT() {
    $user = verifyJWTToken();
    
    if (!$user) {
        // Check if this is an AJAX request
        if (is_ajax()) {
            sendErrorResponse('Authentication required', 401);
        } else {
            // For HTML pages, just return false instead of redirecting
            // This prevents JSON errors on HTML pages
            return false;
        }
    }
    
    return $user;
}

/**
 * JWT Authentication Middleware for specific roles
 */
function requireJWTRole($required_roles) {
    $user = requireJWT();
    
    if (!$user) {
        return false; // Return false instead of redirecting for HTML pages
    }
    
    if (!is_array($required_roles)) {
        $required_roles = [$required_roles];
    }
    
    if (!in_array($user['role'], $required_roles)) {
        if (is_ajax()) {
            sendErrorResponse('Insufficient permissions', 403);
        } else {
            return false; // Return false instead of redirecting for HTML pages
        }
    }
    
    return $user;
}

/**
 * JWT Authentication Middleware for admin only
 */
function requireJWTAdmin() {
    return requireJWTRole(['admin']);
}

/**
 * JWT Authentication Middleware for owner only
 */
function requireJWTOwner() {
    return requireJWTRole(['owner', 'admin']);
}

/**
 * Optional JWT Authentication
 * Returns user data if authenticated, false otherwise
 */
function optionalJWT() {
    return verifyJWTToken();
}

/**
 * Check if user is authenticated via JWT
 */
function isJWTAuthenticated() {
    return verifyJWTToken() !== false;
}

/**
 * Get current authenticated user via JWT
 */
function getCurrentJWTUser() {
    return verifyJWTToken();
}

/**
 * Check if current user has specific role
 */
function hasJWTRole($role) {
    $user = getCurrentJWTUser();
    return $user && $user['role'] === $role;
}

/**
 * Check if current user is admin
 */
function isJWTAdmin() {
    return hasJWTRole('admin');
}

/**
 * Check if current user is owner
 */
function isJWTOwner() {
    return hasJWTRole('owner') || hasJWTRole('admin');
}

/**
 * Helper function to check if request is AJAX
 */
function is_ajax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Logout function that clears JWT token
 */
function jwtLogout() {
    clearJWTTokenCookie();
    
    // Also clear session if it exists
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_destroy();
}

/**
 * Refresh JWT token
 */
function refreshJWTToken() {
    $refresh_token = JWT::getTokenFromCookie('refresh_token');
    
    if (!$refresh_token) {
        return false;
    }
    
    $payload = JWT::verify($refresh_token);
    if (!$payload || !isset($payload->type) || $payload->type !== 'refresh') {
        return false;
    }
    
    // Get user data from database
    $conn = db_connect();
    $stmt = $conn->prepare('SELECT * FROM users WHERE id = ? AND status = "active" LIMIT 1');
    $stmt->bind_param('i', $payload->user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if (!$user) {
        return false;
    }
    
    // Generate new access token
    $new_token = generateJWTToken($user);
    setJWTTokenCookie($new_token);
    
    return $new_token;
}
?>
