<?php
session_start();

// Check if booking data exists
if (!isset($_POST['booking_data']) || !isset($_POST['total_amount']) || !isset($_POST['campsite_name'])) {
    header('Location: Booking.html');
    exit();
}

// Decode booking data
$booking_data = json_decode($_POST['booking_data'], true);
$total_amount = $_POST['total_amount'];
$campsite_name = $_POST['campsite_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camp Ceylon - Payment</title>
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
                <h1 class="text-3xl font-bold">Payment</h1>
                <p class="text-green-100 mt-2">Complete your booking by selecting a payment method</p>
    </div>

    <!-- Payment Content -->
            <div class="p-6">
                
                <!-- Booking Summary -->
                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-3">Booking Summary</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium">Campsite:</span> <?php echo htmlspecialchars($campsite_name); ?>
                        </div>
                        <div>
                            <span class="font-medium">Total Amount:</span> <span class="text-green-600 font-bold">Rs. <?php echo number_format($total_amount, 2); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Select Payment Method</h2>
                    
                    <div class="space-y-4">
                        <!-- Credit Card -->
                        <div class="border border-gray-200 rounded-lg p-4 hover:border-green-500 cursor-pointer transition-colors" 
                             onclick="selectPaymentMethod('credit_card')" id="credit_card_option">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="credit_card" id="credit_card" class="text-green-600">
                                <label for="credit_card" class="flex items-center space-x-3 cursor-pointer">
                                    <i class="fas fa-credit-card text-2xl text-blue-600"></i>
                        <div>
                                        <span class="font-medium">Credit/Debit Card</span>
                                        <p class="text-sm text-gray-600">Pay securely with your card</p>
                        </div>
                                </label>
                    </div>
                </div>

                        <!-- Bank Transfer -->
                        <div class="border border-gray-200 rounded-lg p-4 hover:border-green-500 cursor-pointer transition-colors" 
                             onclick="selectPaymentMethod('bank_transfer')" id="bank_transfer_option">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="bank_transfer" id="bank_transfer" class="text-green-600">
                                <label for="bank_transfer" class="flex items-center space-x-3 cursor-pointer">
                                    <i class="fas fa-university text-2xl text-green-600"></i>
                        <div>
                                        <span class="font-medium">Bank Transfer</span>
                                        <p class="text-sm text-gray-600">Transfer to our bank account</p>
                        </div>
                                </label>
                    </div>
                </div>

                        <!-- Cash on Arrival -->
                        <div class="border border-gray-200 rounded-lg p-4 hover:border-green-500 cursor-pointer transition-colors" 
                             onclick="selectPaymentMethod('cash')" id="cash_option">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="cash" id="cash" class="text-green-600">
                                <label for="cash" class="flex items-center space-x-3 cursor-pointer">
                                    <i class="fas fa-money-bill-wave text-2xl text-green-600"></i>
                                    <div>
                                        <span class="font-medium">Cash on Arrival</span>
                                        <p class="text-sm text-gray-600">Pay when you arrive at the campsite</p>
                        </div>
                                </label>
                        </div>
                    </div>
                </div>
            </div>

                <!-- Payment Details (shown for credit card) -->
                <div id="credit_card_details" class="hidden mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Card Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Card Number</label>
                            <input type="text" placeholder="1234 5678 9012 3456" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Expiry Date</label>
                            <input type="text" placeholder="MM/YY" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">CVV</label>
                            <input type="text" placeholder="123" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cardholder Name</label>
                            <input type="text" placeholder="John Doe" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                </div>

                <!-- Bank Transfer Details (shown for bank transfer) -->
                <div id="bank_transfer_details" class="hidden mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Bank Transfer Details</h3>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="space-y-2 text-sm">
                            <div><strong>Bank:</strong> Bank of Ceylon</div>
                            <div><strong>Account Name:</strong> Camp Ceylon</div>
                            <div><strong>Account Number:</strong> 1234567890</div>
                            <div><strong>Branch:</strong> Colombo Main</div>
                            <div><strong>Reference:</strong> Your Name - <?php echo htmlspecialchars($campsite_name); ?></div>
            </div>
                        <p class="text-blue-700 mt-3 text-sm">Please include your name and campsite as reference when making the transfer.</p>
        </div>
    </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="goBack()" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-3 px-6 rounded-lg font-medium transition-colors duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>Go Back
                    </button>
                    <button onclick="completeBooking()" class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 px-6 rounded-lg font-medium transition-colors duration-300">
                        Complete Booking <i class="fas fa-check ml-2"></i>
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
        function selectPaymentMethod(method) {
            // Hide all payment details
            document.getElementById('credit_card_details').classList.add('hidden');
            document.getElementById('bank_transfer_details').classList.add('hidden');
            
            // Remove active styling from all options
            document.getElementById('credit_card_option').classList.remove('border-green-500', 'bg-green-50');
            document.getElementById('bank_transfer_option').classList.remove('border-green-500', 'bg-green-50');
            document.getElementById('cash_option').classList.remove('border-green-500', 'bg-green-50');
            
            // Add active styling to selected option
            document.getElementById(method + '_option').classList.add('border-green-500', 'bg-green-50');
            
            // Check the radio button
            document.getElementById(method).checked = true;
            
            // Show relevant payment details
            if (method === 'credit_card') {
                document.getElementById('credit_card_details').classList.remove('hidden');
            } else if (method === 'bank_transfer') {
                document.getElementById('bank_transfer_details').classList.remove('hidden');
            }
        }

        function goBack() {
            window.history.back();
        }

        function completeBooking() {
            const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
            
            if (!selectedMethod) {
                alert('Please select a payment method');
                return;
            }

            // Debug: Log the booking data
            console.log('Selected payment method:', selectedMethod.value);
            console.log('Booking data:', <?php echo json_encode($booking_data); ?>);

            // Create form to submit to save_booking.php
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'save_booking.php';
            
            // Add booking_data
            const bookingDataInput = document.createElement('input');
            bookingDataInput.type = 'hidden';
            bookingDataInput.name = 'booking_data';
            bookingDataInput.value = '<?php echo addslashes(json_encode($booking_data)); ?>';
            form.appendChild(bookingDataInput);
            
            // Add payment method
            const paymentMethodInput = document.createElement('input');
            paymentMethodInput.type = 'hidden';
            paymentMethodInput.name = 'payment_method';
            paymentMethodInput.value = selectedMethod.value;
            form.appendChild(paymentMethodInput);
            
            // Add total amount
            const totalAmountInput = document.createElement('input');
            totalAmountInput.type = 'hidden';
            totalAmountInput.name = 'total_amount';
            totalAmountInput.value = '<?php echo $total_amount; ?>';
            form.appendChild(totalAmountInput);
            
            // Add campsite name
            const campsiteNameInput = document.createElement('input');
            campsiteNameInput.type = 'hidden';
            campsiteNameInput.name = 'campsite_name';
            campsiteNameInput.value = '<?php echo addslashes($campsite_name); ?>';
            form.appendChild(campsiteNameInput);
            
            // Debug: Log form data before submission
            console.log('Form data being submitted:');
            console.log('booking_data:', bookingDataInput.value);
            console.log('payment_method:', paymentMethodInput.value);
            console.log('total_amount:', totalAmountInput.value);
            console.log('campsite_name:', campsiteNameInput.value);
            
            // Submit the form
            document.body.appendChild(form);
            form.submit();
        }
    </script>

</body>
</html> 