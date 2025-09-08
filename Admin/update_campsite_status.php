<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['username']) !== 'admin') {
  echo json_encode(['success'=>false,'error'=>'Unauthorized']);
  exit();
}
require_once '../SQL/db_connect.php';
$conn = db_connect();

$input = json_decode(file_get_contents('php://input'), true);
$id = isset($input['id']) ? (int)$input['id'] : 0;
$action = $input['action'] ?? '';
if (!$id || ($action!=='approve' && $action!=='inactivate')) {
  echo json_encode(['success'=>false,'error'=>'Invalid request']);
  exit();
}

// Fetch current campsite
$stmt = $conn->prepare('SELECT status_after_approval FROM campsites WHERE id=? AND status="pending"');
$stmt->bind_param('i',$id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows===0) { echo json_encode(['success'=>false,'error'=>'Campsite not found or not pending']); exit(); }
$row = $res->fetch_assoc();

if ($action==='approve') {
  $final = $row['status_after_approval'] ?: 'active';
  $ustmt = $conn->prepare('UPDATE campsites SET status=?, updated_at=CURRENT_TIMESTAMP WHERE id=?');
  $ustmt->bind_param('si',$final,$id);
} else { // inactivate
  $final = 'inactive';
  $ustmt = $conn->prepare('UPDATE campsites SET status=?, updated_at=CURRENT_TIMESTAMP WHERE id=?');
  $ustmt->bind_param('si',$final,$id);
}

if ($ustmt->execute()) {
  echo json_encode(['success'=>true]);
} else {
  echo json_encode(['success'=>false,'error'=>'Update failed']);
}
