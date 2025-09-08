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
    
    // Get form data
    $campsite_id = $_POST['campsite_id'] ?? null;
    $name = $_POST['name'] ?? '';
    $location = $_POST['location'] ?? '';
    $description = $_POST['description'] ?? '';
    $base_price = $_POST['base_price'] ?? 0;
    $local_price = $_POST['local_price'] ?? 0;
    $foreign_price = $_POST['foreign_price'] ?? 0;
    $type = $_POST['type'] ?? 'Government';
    $permission_needed_raw = $_POST['permission_needed'] ?? 'no';
    $permission_needed = (strtolower((string)$permission_needed_raw) === 'yes' || (string)$permission_needed_raw === '1') ? 1 : 0;
    $emergency_contact = $_POST['emergency_contact'] ?? '';
    $checklist = $_POST['checklist'] ?? '';
    $rules = $_POST['rules'] ?? '';
    $max_capacity = isset($_POST['max_capacity']) ? (int)$_POST['max_capacity'] : null;
    
    // Validate required fields
    if (!$campsite_id || !$name || !$location || !$description) {
        echo json_encode(['success' => false, 'error' => 'Required fields are missing']);
        exit();
    }
    if ($max_capacity !== null && $max_capacity <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid max_capacity']);
        exit();
    }
    
    // Verify the campsite belongs to this owner
    $stmt = $conn->prepare("SELECT id FROM campsites WHERE id = ? AND owner_id = ?");
    $stmt->bind_param("ii", $campsite_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Campsite not found or access denied']);
        exit();
    }
    
    // Update the campsite (include max_capacity)
    $stmt = $conn->prepare(
        "UPDATE campsites SET 
            name = ?, 
            location = ?, 
            description = ?, 
            base_price = ?, 
            local_price = ?, 
            foreign_price = ?, 
            type = ?, 
            permission_needed = ?, 
            emergency_contact = ?, 
            checklist = ?, 
            rules = ?,
            max_capacity = ?,
            status = 'pending'
        WHERE id = ? AND owner_id = ?"
    );
    
    $stmt->bind_param(
        "sssdddsisssiii",
        $name,
        $location,
        $description,
        $base_price,
        $local_price,
        $foreign_price,
        $type,
        $permission_needed,
        $emergency_contact,
        $checklist,
        $rules,
        $max_capacity,
        $campsite_id,
        $_SESSION['user_id']
    );
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Campsite updated successfully! It will be reviewed by admin.']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to update campsite']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>
