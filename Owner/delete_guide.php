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
    
    $input = json_decode(file_get_contents('php://input'), true);
    $guide_id = $input['guide_id'] ?? '';
    
    if (empty($guide_id)) {
        echo json_encode(['success' => false, 'error' => 'Guide ID is required']);
        exit();
    }
    
    // Verify that the guide belongs to this owner's campsite
    $stmt = $conn->prepare("
        SELECT cg.id 
        FROM campsite_guides cg
        JOIN campsites c ON cg.campsite_id = c.id
        WHERE cg.id = ? AND c.owner_id = ?
    ");
    $stmt->bind_param("ii", $guide_id, $owner_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Guide not found or access denied']);
        exit();
    }
    
    // Delete the guide
    $stmt = $conn->prepare("DELETE FROM campsite_guides WHERE id = ?");
    $stmt->bind_param("i", $guide_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Guide deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to delete guide']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>
