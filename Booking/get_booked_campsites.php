<?php
// get_booked_campsites.php

header('Content-Type: application/json');
require_once '../SQL/db_connect.php'; // adjust path if needed

$date = isset($_GET['date']) ? $_GET['date'] : null;

if (!$date) {
    echo json_encode(['error' => 'No date provided']);
    exit;
}

$conn = db_connect();

// Find all campsite_ids that are booked for the given date (overlapping check_in/check_out)
$sql = "SELECT DISTINCT campsite_id FROM bookings 
        WHERE status = 'confirmed'
        AND ? BETWEEN check_in AND check_out";

$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $date);
$stmt->execute();
$result = $stmt->get_result();

$booked = [];
while ($row = $result->fetch_assoc()) {
    $booked[] = $row['campsite_id'];
}

$stmt->close();
$conn->close();

echo json_encode($booked); 