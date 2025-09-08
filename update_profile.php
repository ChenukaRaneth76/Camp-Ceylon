<?php
session_start();
require_once 'SQL/db_connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$username = trim($_POST['username'] ?? '');
$profile_image = null;

// Validate username
if ($username === '' || !preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
    echo json_encode(['success' => false, 'error' => 'Invalid username.']);
    exit();
}

// Handle image upload
if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['profile_image'];
    
    // Check file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'error' => 'Image too large. Maximum size is 5MB.']);
        exit();
    }
    
    // Validate file type
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'error' => 'Invalid image type. Allowed: JPG, PNG, GIF']);
        exit();
    }
    
    // Create directory if it doesn't exist
    $img_dir = 'IMG/profile/';
    if (!is_dir($img_dir)) {
        if (!mkdir($img_dir, 0755, true)) {
            echo json_encode(['success' => false, 'error' => 'Failed to create upload directory.']);
            exit();
        }
    }
    
    // Check if directory is writable
    if (!is_writable($img_dir)) {
        echo json_encode(['success' => false, 'error' => 'Upload directory is not writable.']);
        exit();
    }
    
    // Generate unique filename
    $img_name = 'user_' . $user_id . '_' . time() . '.' . $ext;
    $img_path = $img_dir . $img_name;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $img_path)) {
        echo json_encode(['success' => false, 'error' => 'Failed to save uploaded file.']);
        exit();
    }
    
    $profile_image = $img_path;
}

try {
    $conn = db_connect();
    
    // Check if username is taken by another user
    $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? AND id != ?');
    $stmt->bind_param('si', $username, $user_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Username already taken.']);
        exit();
    }
    
    // Update user
    if ($profile_image) {
        $stmt = $conn->prepare('UPDATE users SET username = ?, profile_image = ? WHERE id = ?');
        $stmt->bind_param('ssi', $username, $profile_image, $user_id);
        $_SESSION['profile_image'] = $profile_image;
    } else {
        $stmt = $conn->prepare('UPDATE users SET username = ? WHERE id = ?');
        $stmt->bind_param('si', $username, $user_id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['username'] = $username;
        echo json_encode([
            'success' => true, 
            'username' => $username, 
            'profile_image' => $profile_image ?? ($_SESSION['profile_image'] ?? null)
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database update failed: ' . $stmt->error]);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?> 