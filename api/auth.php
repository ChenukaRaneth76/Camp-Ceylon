<?php
/**
 * JWT Authentication API Endpoints
 * Handles token refresh, validation, and logout
 */

require_once 'libs/jwt_middleware.php';

// Set content type to JSON
header('Content-Type: application/json');

// Get the action from URL parameter
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'refresh':
        handleTokenRefresh();
        break;
        
    case 'validate':
        handleTokenValidation();
        break;
        
    case 'logout':
        handleLogout();
        break;
        
    case 'me':
        handleGetUserInfo();
        break;
        
    default:
        sendErrorResponse('Invalid action', 400);
        break;
}

/**
 * Handle token refresh
 */
function handleTokenRefresh() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendErrorResponse('Method not allowed', 405);
    }
    
    $new_token = refreshJWTToken();
    
    if ($new_token) {
        sendSuccessResponse([
            'token' => $new_token,
            'expires_in' => JWT_ACCESS_TOKEN_EXPIRE
        ], 'Token refreshed successfully');
    } else {
        sendErrorResponse('Invalid refresh token', 401);
    }
}

/**
 * Handle token validation
 */
function handleTokenValidation() {
    $user = verifyJWTToken();
    
    if ($user) {
        sendSuccessResponse([
            'valid' => true,
            'user' => $user
        ], 'Token is valid');
    } else {
        sendErrorResponse('Invalid or expired token', 401);
    }
}

/**
 * Handle logout
 */
function handleLogout() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendErrorResponse('Method not allowed', 405);
    }
    
    jwtLogout();
    sendSuccessResponse([], 'Logged out successfully');
}

/**
 * Get current user information
 */
function handleGetUserInfo() {
    $user = requireJWT();
    
    if ($user) {
        sendSuccessResponse([
            'user' => $user
        ], 'User information retrieved');
    }
}
?>
