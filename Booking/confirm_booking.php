<?php
session_start();

// Check if booking data exists
if (!isset($_POST['booking_data'])) {
    header('Location: Booking.html');
    exit();
}

// Decode booking data
$booking_data = json_decode($_POST['booking_data'], true);

// Database connection to get campsite details
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'camp_ceylon';

try {
    $conn = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fetch campsite pricing and capacity
    $campsite_stmt = $conn->prepare('SELECT name, base_price, local_price, foreign_price, max_capacity FROM campsites WHERE id = :id AND status = "active" LIMIT 1');
    $campsite_stmt->bindParam(':id', $booking_data['campsite_id']);
    $campsite_stmt->execute();
    $campsite_row = $campsite_stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$campsite_row) {
        throw new Exception('Campsite not found or not active');
    }
    
    $campsite_name = $campsite_row['name'];
    $base_price = (float)$campsite_row['base_price'];
    $local_price = (float)$campsite_row['local_price'];
    $foreign_price = (float)$campsite_row['foreign_price'];
    $max_capacity = (int)$campsite_row['max_capacity'];
    
    // Calculate total
    $total = $base_price + ((int)$booking_data['local_adults'] * $local_price) + ((int)$booking_data['foreign_adults'] * $foreign_price);
    
} catch (Exception $e) {
    error_log("Error in confirm_booking.php: " . $e->getMessage());
    header('Location: error.html');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camp Ceylon - Confirm Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/Home.css">
</head>
<body class="font-[Roboto] bg-[#FBFFF1] text-[#333333] scroll-smooth pt-20">

    <!-- Navbar -->
    <nav class="bg-[#4DAF4A] text-[#F0FFF4] fixed w-full top-0 z-50 transition-all duration-300">
  <div class="max-w-7xl mx-auto px-4 py-3">
    <div class="flex items-center justify-between">
      <!-- Logo -->
      <div class="flex items-center space-x-3">
        <img src="../IMG/lg.png" alt="Camp Ceylon" class="w-10 h-10 rounded-full shadow-lg" />
        <span class="text-2xl font-extrabold bg-gradient-to-r from-white to-yellow-200 bg-clip-text text-transparent">
          Camp Ceylon
        </span>
      </div>

                <!-- Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="../Home.php" class="hover:text-[#F4FFC3] transition-colors duration-200">Home</a>
                    <a href="../Campsites.html" class="hover:text-[#F4FFC3] transition-colors duration-200">Campsites</a>
                    <a href="../Reserve.html" class="hover:text-[#F4FFC3] transition-colors duration-200">Reserve</a>
                    <a href="../About.html" class="hover:text-[#F4FFC3] transition-colors duration-200">About Us</a>
                    <a href="../Contact.html" class="hover:text-[#F4FFC3] transition-colors duration-200">Contact</a>
      </div>
    </div>
  </div>
</nav>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto my-16 p-8">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            
            <!-- Header -->
            <div class="bg-green-600 text-white p-6 text-center">
                <h1 class="text-3xl font-bold">Confirm Your Booking</h1>
                <p class="text-green-100 mt-2">Please review your booking details before proceeding to payment</p>
            </div>
            
            <!-- Booking Details -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Left Column - Personal Details -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Personal Information</h2>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-600">Full Name</label>
                                <p class="text-gray-800"><?php echo htmlspecialchars($booking_data['full_name']); ?></p>
    </div>
                    <div>
                                <label class="text-sm font-medium text-gray-600">ID Number</label>
                                <p class="text-gray-800"><?php echo htmlspecialchars($booking_data['id_number']); ?></p>
                    </div>
                    <div>
                                <label class="text-sm font-medium text-gray-600">Email</label>
                                <p class="text-gray-800"><?php echo htmlspecialchars($booking_data['email']); ?></p>
                    </div>
                    <div>
                                <label class="text-sm font-medium text-gray-600">Mobile</label>
                                <p class="text-gray-800"><?php echo htmlspecialchars($booking_data['mobile']); ?></p>
                    </div>
                    <div>
                                <label class="text-sm font-medium text-gray-600">Address</label>
                                <p class="text-gray-800"><?php echo htmlspecialchars($booking_data['address']); ?></p>
                    </div>
                </div>
            </div>

                    <!-- Right Column - Trip Details -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Trip Details</h2>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-600">Campsite</label>
                                <p class="text-gray-800 font-semibold"><?php echo htmlspecialchars($campsite_name); ?></p>
                            </div>
                    <div>
                                <label class="text-sm font-medium text-gray-600">Check-in</label>
                                <p class="text-gray-800"><?php echo htmlspecialchars($booking_data['check_in']); ?></p>
                    </div>
                    <div>
                                <label class="text-sm font-medium text-gray-600">Check-out</label>
                                <p class="text-gray-800"><?php echo htmlspecialchars($booking_data['check_out']); ?></p>
                    </div>
                    <div>
                                <label class="text-sm font-medium text-gray-600">Local Adults</label>
                                <p class="text-gray-800"><?php echo htmlspecialchars($booking_data['local_adults']); ?></p>
                    </div>
                    <div>
                                <label class="text-sm font-medium text-gray-600">Foreign Adults</label>
                                <p class="text-gray-800"><?php echo htmlspecialchars($booking_data['foreign_adults']); ?></p>
                            </div>
                    </div>
                </div>
            </div>

                <!-- Pricing Breakdown -->
                <div class="mt-8 border-t pt-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Pricing Breakdown</h2>
            <div class="bg-gray-50 p-4 rounded-lg">
                <div class="space-y-2">
                    <div class="flex justify-between">
                                <span>Base Price:</span>
                                <span>Rs. <?php echo number_format($base_price, 2); ?></span>
                    </div>
                    <div class="flex justify-between">
                                <span>Local Adults (<?php echo $booking_data['local_adults']; ?> × Rs. <?php echo number_format($local_price, 2); ?>):</span>
                                <span>Rs. <?php echo number_format($booking_data['local_adults'] * $local_price, 2); ?></span>
                    </div>
                    <div class="flex justify-between">
                                <span>Foreign Adults (<?php echo $booking_data['foreign_adults']; ?> × Rs. <?php echo number_format($foreign_price, 2); ?>):</span>
                                <span>Rs. <?php echo number_format($booking_data['foreign_adults'] * $foreign_price, 2); ?></span>
                    </div>
                    <div class="border-t pt-2 mt-2">
                                <div class="flex justify-between font-bold text-lg">
                                    <span>Total Amount:</span>
                                    <span class="text-green-600">Rs. <?php echo number_format($total, 2); ?></span>
                                </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <button onclick="goBack()" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-3 px-6 rounded-lg font-medium transition-colors duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>Go Back
                    </button>
                    <button onclick="proceedToPayment()" class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 px-6 rounded-lg font-medium transition-colors duration-300">
                        Proceed to Payment <i class="fas fa-credit-card ml-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-[#4DAF4A] text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="text-center">
                <p>&copy; 2025 Camp Ceylon. All rights reserved.</p>
    </div>
  </div>
</footer>

    <script>
        function goBack() {
            window.history.back();
        }

        function proceedToPayment() {
            // Create form to submit to process_payment.php
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'process_payment.php';
            
            // Add booking_data
            const bookingDataInput = document.createElement('input');
            bookingDataInput.type = 'hidden';
            bookingDataInput.name = 'booking_data';
            bookingDataInput.value = '<?php echo addslashes(json_encode($booking_data)); ?>';
            form.appendChild(bookingDataInput);
            
            // Add total amount
            const totalInput = document.createElement('input');
            totalInput.type = 'hidden';
            totalInput.name = 'total_amount';
            totalInput.value = '<?php echo $total; ?>';
            form.appendChild(totalInput);
            
            // Add campsite name
            const campsiteInput = document.createElement('input');
            campsiteInput.type = 'hidden';
            campsiteInput.name = 'campsite_name';
            campsiteInput.value = '<?php echo addslashes($campsite_name); ?>';
            form.appendChild(campsiteInput);
            
            // Submit the form
            document.body.appendChild(form);
            form.submit();
        }
    </script>

</body>
</html> 