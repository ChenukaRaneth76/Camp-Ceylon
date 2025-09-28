<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Database connection
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'camp_ceylon';

try {
    $conn = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fetch active campsites (using location text instead of coordinates)
    $stmt = $conn->prepare('
        SELECT 
            id, 
            name, 
            location,
            description,
            base_price,
            local_price,
            foreign_price,
            max_capacity,
            image_url,
            status,
            type,
            permission_needed,
            emergency_contact
        FROM campsites 
        WHERE status = "active"
        ORDER BY name ASC
    ');
    
    $stmt->execute();
    $campsites = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format the response
    $response = [
        'success' => true,
        'campsites' => $campsites,
        'count' => count($campsites)
    ];
    
    echo json_encode($response, JSON_PRETTY_PRINT);
    
} catch(PDOException $e) {
    $response = [
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage(),
        'campsites' => [],
        'count' => 0
    ];
    
    echo json_encode($response, JSON_PRETTY_PRINT);
} catch(Exception $e) {
    $response = [
        'success' => false,
        'error' => 'General error: ' . $e->getMessage(),
        'campsites' => [],
        'count' => 0
    ];
    
    echo json_encode($response, JSON_PRETTY_PRINT);
}
?>
