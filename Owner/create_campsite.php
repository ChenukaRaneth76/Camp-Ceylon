<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
  echo json_encode(['success'=>false,'error'=>'Unauthorized']);
  exit();
}
require_once '../SQL/db_connect.php';
$conn = db_connect();

$owner_id = (int)$_SESSION['user_id'];

// Validate required fields
$required = ['name','location','description','base_price','local_price','foreign_price','max_capacity'];
foreach ($required as $f) {
  if (!isset($_POST[$f]) || $_POST[$f]==='') {
    echo json_encode(['success'=>false,'error'=>'Missing field: '.$f]);
    exit();
  }
}

$name = trim($_POST['name']);
$location = trim($_POST['location']);
$description = trim($_POST['description']);
$base_price = (float)$_POST['base_price'];
$local_price = (float)$_POST['local_price'];
$foreign_price = (float)$_POST['foreign_price'];
$max_capacity = (int)($_POST['max_capacity'] ?? 0);
$type = $_POST['type'] ?? 'Government';
$status_after_approval = $_POST['status_after_approval'] ?? 'active';
$permission_needed_raw = $_POST['permission_needed'] ?? 'no';
$permission_needed = (strtolower((string)$permission_needed_raw) === 'yes' || (string)$permission_needed_raw === '1') ? 1 : 0;
$emergency_contact = trim($_POST['emergency_contact'] ?? '');
$checklist = trim($_POST['checklist'] ?? '');
$rules = trim($_POST['rules'] ?? '');

// Handle image
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
  echo json_encode(['success'=>false,'error'=>'Image is required']);
  exit();
}
$img = $_FILES['image'];
$ext = strtolower(pathinfo($img['name'], PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','gif'];
if (!in_array($ext,$allowed)) {
  echo json_encode(['success'=>false,'error'=>'Invalid image type']);
  exit();
}
$dir = '../IMG/campsites/';
if (!is_dir($dir)) { if (!mkdir($dir,0755,true)) { echo json_encode(['success'=>false,'error'=>'Failed to create image dir']); exit(); } }
if (!is_writable($dir)) { echo json_encode(['success'=>false,'error'=>'Image dir not writable']); exit(); }
// ✅ FIX: Use uniqid() for unique filenames (prevents overwriting)
$unique_id = uniqid('campsite_'.$owner_id.'_', true);
$filename = $unique_id . '.' . $ext;
$path = $dir . $filename;

if (!move_uploaded_file($img['tmp_name'],$path)) { 
  echo json_encode(['success'=>false,'error'=>'Failed to save image']); 
  exit(); 
}

$image_url = 'IMG/campsites/' . $filename;

if ($max_capacity <= 0) { echo json_encode(['success'=>false,'error'=>'Invalid max_capacity']); exit(); }

// Insert using current schema (no created_at column specified; defaults handle timestamps)
$stmt = $conn->prepare("INSERT INTO campsites (owner_id, name, location, description, base_price, local_price, foreign_price, max_capacity, image_url, permission_needed, emergency_contact, checklist, rules, status_after_approval, status, type) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
if (!$stmt) { echo json_encode(['success'=>false,'error'=>'Prepare failed: '.$conn->error]); exit(); }
$status_value = 'pending';
$stmt->bind_param('isssdddisissssss', $owner_id, $name, $location, $description, $base_price, $local_price, $foreign_price, $max_capacity, $image_url, $permission_needed, $emergency_contact, $checklist, $rules, $status_after_approval, $status_value, $type);
if (!$stmt->execute()) {
  echo json_encode(['success'=>false,'error'=>'DB error: '.$stmt->error]);
  exit();
}
$campsite_id = $conn->insert_id;

// Auto-geocode the campsite
$latitude = null;
$longitude = null;

try {
    // Try to geocode using the campsite name and location
    $geocode_address = $name . ', ' . $location . ', Sri Lanka';
    $geocode_url = 'https://maps.googleapis.com/maps/api/geocode/json?address=' . urlencode($geocode_address) . '&key=AIzaSyB-iUvtV8_44jC7NZJWUxRzdfbESEVDu9w';
    
    $geocode_response = file_get_contents($geocode_url);
    $geocode_data = json_decode($geocode_response, true);
    
    if ($geocode_data['status'] === 'OK' && !empty($geocode_data['results'])) {
        $location_data = $geocode_data['results'][0]['geometry']['location'];
        $latitude = $location_data['lat'];
        $longitude = $location_data['lng'];
        
        // Update the campsite with coordinates
        $update_stmt = $conn->prepare("UPDATE campsites SET latitude = ?, longitude = ? WHERE id = ?");
        $update_stmt->bind_param('ddi', $latitude, $longitude, $campsite_id);
        $update_stmt->execute();
        
        error_log("Auto-geocoded campsite '{$name}': {$latitude}, {$longitude}");
    } else {
        error_log("Failed to geocode campsite '{$name}': " . ($geocode_data['status'] ?? 'Unknown error'));
    }
} catch (Exception $e) {
    error_log("Geocoding error for campsite '{$name}': " . $e->getMessage());
}

// Save guides
$guide_names = $_POST['guide_name'] ?? [];
$guide_phones = $_POST['guide_phone'] ?? [];
if (is_array($guide_names) && is_array($guide_phones)) {
  $gstmt = $conn->prepare('INSERT INTO campsite_guides (campsite_id, guide_name, guide_phone) VALUES (?,?,?)');
  foreach ($guide_names as $idx=>$gname) {
    $gname = trim($gname);
    $gphone = trim($guide_phones[$idx] ?? '');
    if ($gname !== '' && $gphone !== '') {
      $gstmt->bind_param('iss',$campsite_id, $gname, $gphone);
      $gstmt->execute();
    }
  }
}

echo json_encode([
    'success' => true,
    'campsite_id' => $campsite_id,
    'geocoded' => $latitude !== null,
    'coordinates' => $latitude !== null ? ['lat' => $latitude, 'lng' => $longitude] : null,
    'message' => $latitude !== null ? 'Campsite created and automatically geocoded!' : 'Campsite created but geocoding failed - admin can add coordinates manually'
]);
