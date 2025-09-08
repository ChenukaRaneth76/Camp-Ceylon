<?php
// get_booked_dates.php

header('Content-Type: application/json');
require_once '../SQL/db_connect.php';

$campsite_id = isset($_GET['campsite_id']) ? intval($_GET['campsite_id']) : 0;
if (!$campsite_id) {
    echo json_encode(['error' => 'No campsite_id provided']);
    exit;
}

$conn = db_connect();

$sql = "SELECT check_in, check_out FROM bookings 
        WHERE status = 'confirmed' AND campsite_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $campsite_id);
$stmt->execute();
$result = $stmt->get_result();

$booked_dates = [];
while ($row = $result->fetch_assoc()) {
    $start = $row['check_in'];
    $end = $row['check_out'];
    $period = new DatePeriod(
        new DateTime($start),
        new DateInterval('P1D'),
        (new DateTime($end))->modify('+1 day')
    );
    foreach ($period as $date) {
        $booked_dates[] = $date->format('Y-m-d');
    }
}

$stmt->close();
$conn->close();

echo json_encode($booked_dates); 