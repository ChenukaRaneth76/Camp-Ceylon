<?php
session_start();

// Check if user is logged in and is an owner
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit();
}

$owner_id = $_SESSION['user_id'];

require_once '../SQL/db_connect.php';

try {
    $conn = db_connect();
    
    // Validate input
    $campsite_id = $_POST['campsite_id'] ?? '';
    $guide_name = trim($_POST['guide_name'] ?? '');
    $guide_phone = trim($_POST['guide_phone'] ?? '');
    
    if (empty($campsite_id) || empty($guide_name) || empty($guide_phone)) {
        echo json_encode(['success' => false, 'error' => 'All fields are required']);
        exit();
    }
    
    // Verify that the campsite belongs to this owner
    $stmt = $conn->prepare("SELECT id FROM campsites WHERE id = ? AND owner_id = ?");
    $stmt->bind_param("ii", $campsite_id, $owner_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Campsite not found or access denied']);
        exit();
    }
    
    // Insert the guide
    $stmt = $conn->prepare("INSERT INTO campsite_guides (campsite_id, guide_name, guide_phone) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $campsite_id, $guide_name, $guide_phone);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Guide added successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to add guide']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>
