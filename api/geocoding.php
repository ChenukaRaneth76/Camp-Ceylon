<?php
/**
 * Auto Geocoding Service
 * Automatically gets latitude and longitude for campsites using Google Geocoding API
 */

require_once 'SQL/db_connect.php';

// Google Maps API Key for Geocoding (with IP restrictions)
$api_key = 'AIzaSyB-iUvtV8_44jC7NZJWUxRzdfbESEVDu9w';

/**
 * Geocode a location using Google Geocoding API
 */
function geocodeLocation($address, $api_key) {
    $address = urlencode($address . ', Sri Lanka'); // Add Sri Lanka for better results
    
    $url = "https://maps.googleapis.com/maps/api/geocode/json?address={$address}&key={$api_key}";
    
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    
    if ($data['status'] === 'OK' && !empty($data['results'])) {
        $location = $data['results'][0]['geometry']['location'];
        return [
            'success' => true,
            'latitude' => $location['lat'],
            'longitude' => $location['lng'],
            'formatted_address' => $data['results'][0]['formatted_address']
        ];
    }
    
    return [
        'success' => false,
        'error' => $data['status'] ?? 'Unknown error'
    ];
}

/**
 * Auto-geocode all campsites without coordinates
 */
function autoGeocodeCampsites($api_key) {
    $conn = db_connect();
    
    // Get campsites without coordinates
    $stmt = $conn->prepare("
        SELECT id, name, description 
        FROM campsites 
        WHERE latitude IS NULL OR longitude IS NULL
        ORDER BY created_at DESC
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $geocoded = [];
    $failed = [];
    
    while ($row = $result->fetch_assoc()) {
        // Try different address combinations
        $addresses = [
            $row['name'],
            $row['name'] . ' Sri Lanka',
            $row['description'] ?: $row['name']
        ];
        
        $geocoded_successfully = false;
        
        foreach ($addresses as $address) {
            if (empty($address)) continue;
            
            $result_geo = geocodeLocation($address, $api_key);
            
            if ($result_geo['success']) {
                // Update database with coordinates
                $update_stmt = $conn->prepare("
                    UPDATE campsites 
                    SET latitude = ?, longitude = ? 
                    WHERE id = ?
                ");
                $update_stmt->bind_param('ddi', 
                    $result_geo['latitude'], 
                    $result_geo['longitude'], 
                    $row['id']
                );
                
                if ($update_stmt->execute()) {
                    $geocoded[] = [
                        'id' => $row['id'],
                        'name' => $row['name'],
                        'latitude' => $result_geo['latitude'],
                        'longitude' => $result_geo['longitude'],
                        'formatted_address' => $result_geo['formatted_address']
                    ];
                    $geocoded_successfully = true;
                    break;
                }
            }
            
            // Add delay to avoid rate limiting
            usleep(100000); // 0.1 second delay
        }
        
        if (!$geocoded_successfully) {
            $failed[] = [
                'id' => $row['id'],
                'name' => $row['name']
            ];
        }
    }
    
    return [
        'geocoded' => $geocoded,
        'failed' => $failed,
        'total_processed' => count($geocoded) + count($failed)
    ];
}

/**
 * Get coordinates for a specific campsite
 */
function getCampsiteCoordinates($campsite_id) {
    $conn = db_connect();
    
    $stmt = $conn->prepare("
        SELECT id, name, latitude, longitude 
        FROM campsites 
        WHERE id = ?
    ");
    $stmt->bind_param('i', $campsite_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        return $row;
    }
    
    return null;
}

// Handle API requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'geocode_all':
            $result = autoGeocodeCampsites($api_key);
            header('Content-Type: application/json');
            echo json_encode($result);
            break;
            
        case 'geocode_single':
            $campsite_id = $_POST['campsite_id'] ?? '';
            $campsite_name = $_POST['campsite_name'] ?? '';
            
            if ($campsite_id && $campsite_name) {
                $geo_result = geocodeLocation($campsite_name, $api_key);
                
                if ($geo_result['success']) {
                    $conn = db_connect();
                    $update_stmt = $conn->prepare("
                        UPDATE campsites 
                        SET latitude = ?, longitude = ? 
                        WHERE id = ?
                    ");
                    $update_stmt->bind_param('ddi', 
                        $geo_result['latitude'], 
                        $geo_result['longitude'], 
                        $campsite_id
                    );
                    
                    if ($update_stmt->execute()) {
                        echo json_encode([
                            'success' => true,
                            'latitude' => $geo_result['latitude'],
                            'longitude' => $geo_result['longitude'],
                            'formatted_address' => $geo_result['formatted_address']
                        ]);
                    } else {
                        echo json_encode(['success' => false, 'error' => 'Database update failed']);
                    }
                } else {
                    echo json_encode(['success' => false, 'error' => $geo_result['error']]);
                }
            } else {
                echo json_encode(['success' => false, 'error' => 'Missing parameters']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'error' => 'Invalid action']);
    }
} else {
    // GET request - show geocoding status
    $conn = db_connect();
    
    $stmt = $conn->prepare("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN latitude IS NOT NULL AND longitude IS NOT NULL THEN 1 ELSE 0 END) as geocoded,
            SUM(CASE WHEN latitude IS NULL OR longitude IS NULL THEN 1 ELSE 0 END) as missing
        FROM campsites
    ");
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    header('Content-Type: application/json');
    echo json_encode($result);
}
?>
