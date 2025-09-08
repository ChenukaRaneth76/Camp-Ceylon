<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in and is owner
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit();
}

require_once '../SQL/db_connect.php';

try {
    $conn = db_connect();
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    $campsite_id = $input['campsite_id'] ?? null;
    $new_status = $input['status'] ?? '';
    
    // Validate input
    if (!$campsite_id || !in_array($new_status, ['active', 'inactive'])) {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        exit();
    }
    
    // Verify the campsite belongs to this owner
    $stmt = $conn->prepare("SELECT id, status FROM campsites WHERE id = ? AND owner_id = ?");
    $stmt->bind_param("ii", $campsite_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Campsite not found or access denied']);
        exit();
    }
    
    $campsite = $result->fetch_assoc();
    
    // If changing to active, set status to pending for admin approval
    // If changing to inactive, set status to inactive immediately
    if ($new_status === 'active') {
        $status_to_set = 'pending';
        $message = 'Status change to active submitted for admin approval.';
    } else {
        $status_to_set = 'inactive';
        $message = 'Campsite status changed to inactive successfully.';
    }
    
    // Update the campsite status
    $stmt = $conn->prepare("UPDATE campsites SET status = ? WHERE id = ? AND owner_id = ?");
    $stmt->bind_param("sii", $status_to_set, $campsite_id, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true, 
            'message' => $message,
            'new_status' => $status_to_set
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to update campsite status']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>




