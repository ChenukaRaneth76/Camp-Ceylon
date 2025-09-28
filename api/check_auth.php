<?php
/**
 * Simple authentication check endpoint
 * Returns authentication status for frontend JavaScript
 */

session_start();
require_once '../libs/jwt_config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check authentication using multiple methods
$isAuthenticated = false;
$user = null;

// Method 1: Check JWT token
$jwtUser = verifyJWTToken();
if ($jwtUser) {
    $isAuthenticated = true;
    $user = $jwtUser;
}

// Method 2: Check PHP session
if (!$isAuthenticated && isset($_SESSION['user_id'])) {
    $isAuthenticated = true;
    $user = [
        'user_id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? 'Unknown',
        'role' => $_SESSION['role'] ?? 'user',
        'full_name' => $_SESSION['full_name'] ?? 'Unknown User',
        'profile_image' => $_SESSION['profile_image'] ?? null
    ];
}

// Return response
echo json_encode([
    'authenticated' => $isAuthenticated,
    'user' => $user,
    'session_id' => session_id(),
    'cookies' => $_COOKIE
]);
?>
