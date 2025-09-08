<?php
// Get booking details from URL parameters
$booking_id = $_GET['booking_id'] ?? '';
$campsite_name = $_GET['campsite_name'] ?? '';
$total = $_GET['total'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camp Ceylon - Booking Confirmed</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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
                    <a href="../Home.html" class="hover:text-[#F4FFC3] transition-colors duration-200">Home</a>
                    <a href="../Campsites.html" class="hover:text-[#F4FFC3] transition-colors duration-200">Campsites</a>
                    <a href="../Reserve.html" class="hover:text-[#F4FFC3] transition-colors duration-200">Reserve</a>
                    <a href="../About.html" class="hover:text-[#F4FFC3] transition-colors duration-200">About Us</a>
                    <a href="../Contact.html" class="hover:text-[#F4FFC3] transition-colors duration-200">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-2xl mx-auto my-16 p-8">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            
            <!-- Header -->
            <div class="bg-green-600 text-white p-6 text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check-circle text-green-600 text-4xl"></i>
                </div>
                <h1 class="text-3xl font-bold">Booking Confirmed!</h1>
                <p class="text-green-100 mt-2">Your camping adventure is all set!</p>
            </div>

            <!-- Success Content -->
            <div class="p-6">
                
                <?php if (!empty($campsite_name)): ?>
                    <div class="text-center mb-6">
                        <h2 class="text-2xl font-bold text-green-700"><?php echo htmlspecialchars($campsite_name); ?></h2>
                    </div>
                <?php endif; ?>

                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h2 class="text-xl font-semibold mb-4 text-center">Booking Details</h2>
                    <div class="space-y-3 text-center">
                        <?php if (!empty($booking_id)): ?>
                            <p><span class="font-medium">Booking ID:</span> <span class="text-green-600 font-bold">#<?php echo str_pad($booking_id, 6, '0', STR_PAD_LEFT); ?></span></p>
                        <?php endif; ?>
                        
                        <?php if (!empty($total)): ?>
                            <p><span class="font-medium">Total Amount:</span> <span class="text-green-600 font-bold">Rs. <?php echo number_format($total, 2); ?></span></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="text-center space-y-4">
                    <p class="text-gray-600">We've sent a confirmation email with all the details. Please check your inbox.</p>
                    
                    <div class="space-y-3">
                        <a href="../Home.html" class="inline-block bg-green-600 hover:bg-green-700 text-white py-3 px-6 rounded-lg font-medium transition-colors duration-300">
                            <i class="fas fa-home mr-2"></i>Return to Home
                        </a>
                        
                        <a href="../Reserve.html" class="inline-block bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-lg font-medium transition-colors duration-300">
                            <i class="fas fa-campground mr-2"></i>Book Another Campsite
                        </a>
                    </div>
                    
                    <p class="text-sm text-gray-500 mt-6">Need help? Contact our support team at support@campceylon.lk</p>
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

</body>
</html>


