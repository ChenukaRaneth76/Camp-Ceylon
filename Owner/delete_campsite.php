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
    
    // Validate input
    if (!$campsite_id) {
        echo json_encode(['success' => false, 'error' => 'Campsite ID is required']);
        exit();
    }
    
    // Verify the campsite belongs to this owner
    $stmt = $conn->prepare("SELECT id, name FROM campsites WHERE id = ? AND owner_id = ?");
    $stmt->bind_param("ii", $campsite_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Campsite not found or access denied']);
        exit();
    }
    
    $campsite = $result->fetch_assoc();
    
    // Check if there are any active bookings for this campsite
    $stmt = $conn->prepare("SELECT COUNT(*) as booking_count FROM bookings WHERE campsite_id = ? AND check_out >= CURDATE()");
    $stmt->bind_param("i", $campsite_id);
    $stmt->execute();
    $booking_result = $stmt->get_result()->fetch_assoc();
    
    if ($booking_result['booking_count'] > 0) {
        echo json_encode(['success' => false, 'error' => 'Cannot delete campsite with active bookings']);
        exit();
    }
    
    // Delete the campsite
    $stmt = $conn->prepare("DELETE FROM campsites WHERE id = ? AND owner_id = ?");
    $stmt->bind_param("ii", $campsite_id, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true, 
            'message' => 'Campsite "' . $campsite['name'] . '" deleted successfully.'
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to delete campsite']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>




