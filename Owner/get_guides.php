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
    
    // Get guides for owner's campsites
    $stmt = $conn->prepare("
        SELECT cg.*, c.name as campsite_name
        FROM campsite_guides cg
        JOIN campsites c ON cg.campsite_id = c.id
        WHERE c.owner_id = ?
        ORDER BY cg.created_at DESC
    ");
    $stmt->bind_param("i", $owner_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $guides = [];
    while ($row = $result->fetch_assoc()) {
        $guides[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'guides' => $guides
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
