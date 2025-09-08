<?php
// Simple test to verify booking data flow
echo "<h1>Booking Test Page</h1>";

// Test 1: Check if we can connect to database
try {
    $conn = new PDO("mysql:host=localhost;dbname=camp_ceylon", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Test 2: Check if campsites exist
    $stmt = $conn->prepare("SELECT id, name, status FROM campsites WHERE status = 'active'");
    $stmt->execute();
    $campsites = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<p style='color: green;'>✓ Found " . count($campsites) . " active campsites:</p>";
    echo "<ul>";
    foreach ($campsites as $campsite) {
        echo "<li>ID: {$campsite['id']} - {$campsite['name']} ({$campsite['status']})</li>";
    }
    echo "</ul>";
    
    // Test 3: Check if we can fetch specific campsite data
    if (count($campsites) > 0) {
        $test_id = $campsites[0]['id'];
        $stmt = $conn->prepare("SELECT name, base_price, local_price, foreign_price, max_capacity FROM campsites WHERE id = ?");
        $stmt->execute([$test_id]);
        $test_campsite = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($test_campsite) {
            echo "<p style='color: green;'>✓ Test campsite data fetch successful:</p>";
            echo "<ul>";
            echo "<li>Name: {$test_campsite['name']}</li>";
            echo "<li>Base Price: {$test_campsite['base_price']}</li>";
            echo "<li>Local Price: {$test_campsite['local_price']}</li>";
            echo "<li>Foreign Price: {$test_campsite['foreign_price']}</li>";
            echo "<li>Max Capacity: {$test_campsite['max_capacity']}</li>";
            echo "</ul>";
        }
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
}

// Test 4: Check if we can simulate a booking
echo "<h2>Test Booking Simulation</h2>";
echo "<form method='post' action='test_booking.php'>";
echo "<p>Test campsite ID: <input type='number' name='test_campsite_id' value='4' required></p>";
echo "<p>Test local adults: <input type='number' name='test_local_adults' value='2' required></p>";
echo "<p>Test foreign adults: <input type='number' name='test_foreign_adults' value='1' required></p>";
echo "<input type='submit' value='Test Booking Calculation'>";
echo "</form>";

if ($_POST) {
    try {
        $test_campsite_id = $_POST['test_campsite_id'];
        $test_local_adults = $_POST['test_local_adults'];
        $test_foreign_adults = $_POST['test_foreign_adults'];
        
        $stmt = $conn->prepare("SELECT name, base_price, local_price, foreign_price, max_capacity FROM campsites WHERE id = ? AND status = 'active'");
        $stmt->execute([$test_campsite_id]);
        $test_campsite = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($test_campsite) {
            $base_price = (float)$test_campsite['base_price'];
            $local_price = (float)$test_campsite['local_price'];
            $foreign_price = (float)$test_campsite['foreign_price'];
            $max_capacity = (int)$test_campsite['max_capacity'];
            
            $total = $base_price + ($test_local_adults * $local_price) + ($test_foreign_adults * $foreign_price);
            $num_people = $test_local_adults + $test_foreign_adults;
            
            echo "<h3>Test Results:</h3>";
            echo "<p><strong>Campsite:</strong> {$test_campsite['name']}</p>";
            echo "<p><strong>Base Price:</strong> Rs. {$base_price}</p>";
            echo "<p><strong>Local Adults:</strong> {$test_local_adults} × Rs. {$local_price} = Rs. " . ($test_local_adults * $local_price) . "</p>";
            echo "<p><strong>Foreign Adults:</strong> {$test_foreign_adults} × Rs. {$foreign_price} = Rs. " . ($test_foreign_adults * $foreign_price) . "</p>";
            echo "<p><strong>Total Amount:</strong> Rs. {$total}</p>";
            echo "<p><strong>Number of People:</strong> {$num_people}</p>";
            echo "<p><strong>Max Capacity:</strong> {$max_capacity}</p>";
            
            if ($max_capacity > 0 && $num_people > $max_capacity) {
                echo "<p style='color: red;'>✗ Exceeds max capacity!</p>";
            } else {
                echo "<p style='color: green;'>✓ Within capacity limits</p>";
            }
        } else {
            echo "<p style='color: red;'>✗ Campsite not found or not active</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>✗ Test error: " . $e->getMessage() . "</p>";
    }
}
?>


