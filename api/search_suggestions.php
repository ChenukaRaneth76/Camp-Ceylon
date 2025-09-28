<?php
session_start();
header('Content-Type: application/json');

// Simple test for search suggestions
if (isset($_GET['test'])) {
    echo json_encode(['success' => true, 'message' => 'Search API is working!', 'timestamp' => date('Y-m-d H:i:s')]);
    exit();
}

require_once '../SQL/db_connect.php';

try {
    $conn = db_connect();
    
    $searchTerm = $_GET['q'] ?? '';
    
    if (strlen($searchTerm) < 2) {
        echo json_encode(['success' => true, 'suggestions' => []]);
        exit();
    }
    
    $searchTerm = '%' . $searchTerm . '%';
    
    // Search campsites by name, location, and description
    $stmt = $conn->prepare("
        SELECT id, name, location, description, type, status
        FROM campsites 
        WHERE (name LIKE ? OR location LIKE ? OR description LIKE ?) 
        AND status = 'active'
        ORDER BY name ASC
        LIMIT 8
    ");
    
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $suggestions = [];
    while ($row = $result->fetch_assoc()) {
        $suggestions[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'location' => $row['location'],
            'type' => $row['type'],
            'url' => "Reserve.html?search=" . urlencode($row['name'])
        ];
    }
    
    echo json_encode([
        'success' => true,
        'suggestions' => $suggestions
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>