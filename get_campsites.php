<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'SQL/db_connect.php';

try {
    $conn = db_connect();

    // Check if user is logged in
    $user_id = $_SESSION['user_id'] ?? null;
    $user_role = $_SESSION['role'] ?? null;

    // Debug: check campsites stats
    $debug_stmt = $conn->prepare("
        SELECT 
            COUNT(*) AS total, 
            SUM(CASE WHEN owner_id IS NOT NULL THEN 1 ELSE 0 END) AS owner_added, 
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending 
        FROM campsites
    ");
    $debug_stmt->execute();
    $debug_result = $debug_stmt->get_result()->fetch_assoc();

    // Fetch all campsites (including pending for testing)
    $stmt = $conn->prepare("
        SELECT 
            id,
            name,
            description AS description_text,
            base_price,
            local_price,
            foreign_price,
            max_capacity,
            image_url,
            type,
            status,
            owner_id,
            permission_needed,
            emergency_contact,
            checklist,
            rules,
            status_after_approval,
            created_at
        FROM campsites
        ORDER BY created_at DESC
    ");
    $stmt->execute();
    $result = $stmt->get_result();

    $campsites = [];
    while ($row = $result->fetch_assoc()) {
        // Use DB image_url first, fallback to default image
        $image_path = $row['image_url'] ?? 'IMG/hp.jpg';

        // Fallback for government/known sites
        if ($image_path === 'IMG/hp.jpg') {
            $name_lower = strtolower($row['name']);
            if (strpos($name_lower, 'horton') !== false) $image_path = 'IMG/hp.jpg';
            elseif (strpos($name_lower, 'yala') !== false) $image_path = 'IMG/yala.jpg';
            elseif (strpos($name_lower, 'minneriya') !== false) $image_path = 'IMG/mnn.jpeg';
            elseif (strpos($name_lower, 'great western') !== false) $image_path = 'IMG/Great western mountain.jpg';
            elseif (strpos($name_lower, 'knuckles') !== false) $image_path = 'IMG/Knuckles Five peaks.jpg';
            elseif (strpos($name_lower, 'hulangala') !== false) $image_path = 'IMG/hulangala.jpg';
            elseif (strpos($name_lower, 'wangedigala') !== false) $image_path = 'IMG/wangedigala.jpg';
            elseif (strpos($name_lower, 'wali wanguwa') !== false) $image_path = 'IMG/wali wanguwa.jpg';
            elseif (strpos($name_lower, 'bambaragala') !== false) $image_path = 'IMG/Bambaragala pathana.jpg';
            elseif (strpos($name_lower, 'idalgashinna') !== false) $image_path = 'IMG/idalgashinna.jpg';
            elseif (strpos($name_lower, 'chariotpath') !== false) $image_path = 'IMG/Chariotpath.jpg';
            elseif (strpos($name_lower, 'kabaragala') !== false) $image_path = 'IMG/Kabaragala.jpg';
            elseif (strpos($name_lower, 'narangala') !== false) $image_path = 'IMG/Narangala.jpg';
            elseif (strpos($name_lower, 'haritha kanda') !== false) $image_path = 'IMG/Haritha Kanda.jpg';
            elseif (strpos($name_lower, 'blue beach') !== false) $image_path = 'IMG/Blue beach Island.jpg';
            elseif (strpos($name_lower, 'usangoda') !== false) $image_path = 'IMG/Usangoda.jpg';
            elseif (strpos($name_lower, 'jungle beach') !== false) $image_path = 'IMG/Jungle Beach.jpg';
            elseif (strpos($name_lower, 'ohiya') !== false) $image_path = 'IMG/Ohiya.jpg';
            elseif (strpos($name_lower, 'danigala') !== false) $image_path = 'IMG/Danigala.jpg';
            elseif (strpos($name_lower, 'rakshagala') !== false) $image_path = 'IMG/Rakshagala.jpg';
            elseif (strpos($name_lower, 'punagala') !== false) $image_path = 'IMG/Punagala.jpg';
        }

        // Default rating (can be updated later)
        $rating = 4.5;

        $campsites[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'desc' => $row['description_text'] ?: 'A beautiful campsite with stunning natural surroundings.',
            'img' => $image_path,
            'type' => $row['type'] ?: 'Government',
            'rating' => $rating,
            'base_price' => $row['base_price'],
            'local_price' => $row['local_price'],
            'foreign_price' => $row['foreign_price'],
            'max_capacity' => $row['max_capacity'],
            'permission_needed' => $row['permission_needed'],
            'emergency_contact' => $row['emergency_contact'],
            'checklist' => $row['checklist'],
            'rules' => $row['rules'],
            'owner_id' => $row['owner_id'],
            'is_owner_added' => !is_null($row['owner_id']),
            'status' => $row['status'],
            'status_warning' => $row['status'] === 'pending' ? 'This campsite is pending admin approval' : null
        ];
    }

    echo json_encode([
        'success' => true,
        'campsites' => $campsites,
        'total' => count($campsites),
        'debug' => [
            'total_in_db' => $debug_result['total'],
            'owner_added_in_db' => $debug_result['owner_added'],
            'pending_in_db' => $debug_result['pending'],
            'user_id' => $user_id,
            'user_role' => $user_role
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
