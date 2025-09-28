<?php
// Debug script to check booking process
session_start();

echo "<h1>Camp Ceylon Booking Debug</h1>";

// Check if there are any session errors
if (isset($_SESSION['booking_error'])) {
    echo "<h2>Session Error Details:</h2>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($_SESSION['booking_error']) . "</p>";
    if (isset($_SESSION['booking_data'])) {
        echo "<p><strong>Booking Data:</strong></p>";
        echo "<pre>" . print_r($_SESSION['booking_data'], true) . "</pre>";
    }
    // Clear session data
    unset($_SESSION['booking_error']);
    unset($_SESSION['booking_data']);
}

// Check database connection and campsites
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'camp_ceylon';

try {
    $conn = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Database Connection:</h2>";
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Check campsites
    $stmt = $conn->prepare('SELECT id, name, status, base_price, local_price, foreign_price FROM campsites ORDER BY id');
    $stmt->execute();
    $campsites = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Available Campsites:</h2>";
    if (count($campsites) > 0) {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>ID</th><th>Name</th><th>Status</th><th>Base Price</th><th>Local Price</th><th>Foreign Price</th></tr>";
        foreach ($campsites as $campsite) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($campsite['id']) . "</td>";
            echo "<td>" . htmlspecialchars($campsite['name']) . "</td>";
            echo "<td>" . htmlspecialchars($campsite['status']) . "</td>";
            echo "<td>Rs. " . number_format($campsite['base_price'], 2) . "</td>";
            echo "<td>Rs. " . number_format($campsite['local_price'], 2) . "</td>";
            echo "<td>Rs. " . number_format($campsite['foreign_price'], 2) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<h2>Test Booking Links:</h2>";
        foreach ($campsites as $campsite) {
            if ($campsite['status'] === 'active') {
                echo "<p><a href='Booking.html?site_id=" . $campsite['id'] . "' target='_blank'>Test Booking for: " . htmlspecialchars($campsite['name']) . " (ID: " . $campsite['id'] . ")</a></p>";
            }
        }
    } else {
        echo "<p style='color: red;'>✗ No campsites found in database</p>";
    }
    
    // Check recent bookings
    $stmt = $conn->prepare('SELECT id, campsite_id, full_name, booking_date, status FROM bookings ORDER BY booking_date DESC LIMIT 5');
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Recent Bookings:</h2>";
    if (count($bookings) > 0) {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>Booking ID</th><th>Campsite ID</th><th>Name</th><th>Booking Date</th><th>Status</th></tr>";
        foreach ($bookings as $booking) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($booking['id']) . "</td>";
            echo "<td>" . htmlspecialchars($booking['campsite_id']) . "</td>";
            echo "<td>" . htmlspecialchars($booking['full_name']) . "</td>";
            echo "<td>" . htmlspecialchars($booking['booking_date']) . "</td>";
            echo "<td>" . htmlspecialchars($booking['status']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No recent bookings found</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2>Database Connection:</h2>";
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
}

echo "<h2>PHP Error Log (Last 10 lines):</h2>";
$error_log = ini_get('error_log');
if ($error_log && file_exists($error_log)) {
    $lines = file($error_log);
    $last_lines = array_slice($lines, -10);
    echo "<pre>" . htmlspecialchars(implode('', $last_lines)) . "</pre>";
} else {
    echo "<p>Error log not found or not accessible</p>";
}

echo "<h2>Quick Actions:</h2>";
echo "<p><a href='test_booking_process.php'>Run Booking Process Test</a></p>";
echo "<p><a href='../Campsites.html'>Go to Campsites Page</a></p>";
echo "<p><a href='../Reserve.html'>Go to Reserve Page</a></p>";
?>
