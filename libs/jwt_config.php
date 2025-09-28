<?php
/**
 * JWT Configuration
 * Configure JWT settings for your application
 */

// JWT Secret Key - CHANGE THIS IN PRODUCTION!
// Generate a secure random key: Creates secure JWT tokens with user data payload
define('JWT_SECRET_KEY', 'your-super-secret-jwt-key-change-this-in-production-2024');

// JWT Token expiration times (in seconds)
define('JWT_ACCESS_TOKEN_EXPIRE', 3600);  // 1 hour
define('JWT_REFRESH_TOKEN_EXPIRE', 604800); // 7 days

// JWT Cookie settings
define('JWT_COOKIE_NAME', 'jwt_token');
define('JWT_COOKIE_SECURE', false); // Set to true in production with HTTPS
define('JWT_COOKIE_HTTPONLY', true);
define('JWT_COOKIE_SAMESITE', 'Strict');

// JWT Algorithm
define('JWT_ALGORITHM', 'HS256');

// Include JWT library
require_once __DIR__ . '/JWT.php';

// Set the secret key
JWT::setSecretKey(JWT_SECRET_KEY);

/**
 * Generate JWT token for user
 */
function generateJWTToken($user) {
    $now = time();
    $payload = [
        'iss' => 'camp-ceylon', // Issuer
        'aud' => 'camp-ceylon-users', // Audience
        'iat' => $now, // Issued at
        'exp' => $now + JWT_ACCESS_TOKEN_EXPIRE, // Expiration
        'sub' => $user['id'], // Subject (user ID)
        'user_id' => $user['id'],
        'username' => $user['username'],
        'role' => $user['role'],
        'full_name' => $user['full_name'],
        'profile_image' => $user['profile_image'] ?? null
    ];
    
    return JWT::encode($payload);
}

/**
 * Generate refresh token
 */
function generateRefreshToken($user) {
    $now = time();
    $payload = [
        'iss' => 'camp-ceylon',
        'aud' => 'camp-ceylon-users',
        'iat' => $now,
        'exp' => $now + JWT_REFRESH_TOKEN_EXPIRE,
        'sub' => $user['id'],
        'type' => 'refresh',
        'user_id' => $user['id']
    ];
    
    return JWT::encode($payload);
}

/**
 * Verify JWT token and return user data
 */
function verifyJWTToken($token = null) {
    if (!$token) {
        $token = JWT::getTokenFromHeader() ?: JWT::getTokenFromCookie();
    }
    
    if (!$token) {
        return false;
    }
    
    $payload = JWT::verify($token);
    if (!$payload) {
        return false;
    }
    
    return [
        'user_id' => $payload->user_id,
        'username' => $payload->username,
        'role' => $payload->role,
        'full_name' => $payload->full_name,
        'profile_image' => $payload->profile_image ?? null
    ];
}

/**
 * Set JWT token cookie
 */
function setJWTTokenCookie($token) {
    JWT::setTokenCookie($token, JWT_COOKIE_NAME, JWT_ACCESS_TOKEN_EXPIRE);
}

/**
 * Clear JWT token cookie
 */
function clearJWTTokenCookie() {
    JWT::clearTokenCookie(JWT_COOKIE_NAME);
}

/**
 * Send JSON response
 */
function sendJSONResponse($data, $status_code = 200) {
    http_response_code($status_code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

/**
 * Send error response
 */
function sendErrorResponse($message, $status_code = 400) {
    sendJSONResponse(['success' => false, 'error' => $message], $status_code);
}

/**
 * Send success response
 */
function sendSuccessResponse($data = [], $message = 'Success') {
    sendJSONResponse(['success' => true, 'message' => $message, 'data' => $data]);
}
?>
