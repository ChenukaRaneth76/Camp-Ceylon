<?php
session_start();

// Check if booking data exists
if (!isset($_POST['booking_data']) || !isset($_POST['payment_method'])) {
    // Debug: Log what we received
    error_log("save_booking.php - POST data received: " . print_r($_POST, true));
    header('Location: Booking.html');
    exit();
}

// Decode booking data
$booking_data = json_decode($_POST['booking_data'], true);
$payment_method = $_POST['payment_method'];

// Debug: Log the decoded data
error_log("save_booking.php - Decoded booking_data: " . print_r($booking_data, true));

// Database connection
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'camp_ceylon';

try {
    $conn = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get user_id if user is logged in
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    // Debug: Check what campsite_id we received
    if (!isset($booking_data['campsite_id']) || empty($booking_data['campsite_id'])) {
        error_log("save_booking.php - campsite_id missing or empty. booking_data: " . print_r($booking_data, true));
        throw new Exception('No campsite_id provided in booking data. Received: ' . print_r($booking_data, true));
    }
    
    // Fetch campsite pricing and capacity
    $campsite_stmt = $conn->prepare('SELECT name, base_price, local_price, foreign_price, max_capacity FROM campsites WHERE id = :id AND status = "active" LIMIT 1');
    $campsite_stmt->bindParam(':id', $booking_data['campsite_id']);
    $campsite_stmt->execute();
    $campsite_row = $campsite_stmt->fetch(PDO::FETCH_ASSOC);
    if (!$campsite_row) {
        throw new Exception('Campsite not found or not active. ID: ' . $booking_data['campsite_id']);
    }
    $campsite_name = $campsite_row['name'];
    $base_price = (float)$campsite_row['base_price'];
    $local_price = (float)$campsite_row['local_price'];
    $foreign_price = (float)$campsite_row['foreign_price'];
    $max_capacity = (int)$campsite_row['max_capacity'];

    // Enforce capacity
    $num_people = (int)$booking_data['local_adults'] + (int)$booking_data['foreign_adults'];
    if ($max_capacity > 0 && $num_people > $max_capacity) {
        throw new Exception('Exceeds campsite max capacity');
    }

    // Calculate total using per-campsite pricing
    $total = $base_price + ((int)$booking_data['local_adults'] * $local_price) + ((int)$booking_data['foreign_adults'] * $foreign_price);

    // Prepare SQL statement
    $sql = "INSERT INTO bookings (
        user_id, campsite_id, id_number, full_name, address, telephone, mobile, email,
        check_in, check_out, local_adults, foreign_adults,
        total_amount, payment_method, booking_date, status
    ) VALUES (
        :user_id, :campsite_id, :id_number, :full_name, :address, :telephone, :mobile, :email,
        :check_in, :check_out, :local_adults, :foreign_adults,
        :total_amount, :payment_method, NOW(), 'confirmed'
    )";

    $stmt = $conn->prepare($sql);

    // Bind parameters
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':campsite_id', $booking_data['campsite_id']);
    $stmt->bindParam(':id_number', $booking_data['id_number']);
    $stmt->bindParam(':full_name', $booking_data['full_name']);
    $stmt->bindParam(':address', $booking_data['address']);
    $stmt->bindParam(':telephone', $booking_data['telephone']);
    $stmt->bindParam(':mobile', $booking_data['mobile']);
    $stmt->bindParam(':email', $booking_data['email']);
    $stmt->bindParam(':check_in', $booking_data['check_in']);
    $stmt->bindParam(':check_out', $booking_data['check_out']);
    $stmt->bindParam(':local_adults', $booking_data['local_adults']);
    $stmt->bindParam(':foreign_adults', $booking_data['foreign_adults']);
    $stmt->bindParam(':total_amount', $total);
    $stmt->bindParam(':payment_method', $payment_method);

    // Execute the statement
    $stmt->execute();
    $booking_id = $conn->lastInsertId();

    // Set booking_id in booking_data for PDF
    $booking_data['booking_id'] = $booking_id;
    $booking_data['campsite_name'] = $campsite_name;

    // Clear session data
    session_unset();
    session_destroy();

    // Try to generate PDFs, but don't fail if there are issues
    $booking_pdf_content = '';
    $permission_pdf_content = '';
    
    try {
        // Generate booking PDF
        ob_start();
        include 'generate_booking_pdf.php';
        $booking_pdf_content = ob_get_clean();
    } catch (Exception $e) {
        error_log("PDF Generation Error (Booking): " . $e->getMessage());
        $booking_pdf_content = '';
    }
    
    try {
        // Generate permission PDF
        ob_start();
        include 'generate_permission_pdf.php';
        $permission_pdf_content = ob_get_clean();
    } catch (Exception $e) {
        error_log("PDF Generation Error (Permission): " . $e->getMessage());
        $permission_pdf_content = '';
    }

    // Try to send email, but don't fail if there are issues
    try {
        require_once '../libs/PHPMailer/src/PHPMailer.php';
        require_once '../libs/PHPMailer/src/SMTP.php';
        require_once '../libs/PHPMailer/src/Exception.php';
        
        // Use statements must be at file level, not inside functions/blocks
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'chenukaraneth@gmail.com';
        $mail->Password = 'krpu jvao hhsw xgsb';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->setFrom('chenukaraneth@gmail.com', 'Camp Ceylon');
        $mail->addAddress($booking_data['email'], $booking_data['full_name']);
        $mail->isHTML(true);
        $mail->Subject = 'Your Booking Confirmation - Camp Ceylon';
        $mail->Body =
            '<h2>Thank you for your booking!</h2>' .
            '<b>Campsite:</b> ' . htmlspecialchars($booking_data['campsite_name']) . '<br>' .
            '<b>Name:</b> ' . htmlspecialchars($booking_data['full_name']) . '<br>' .
            '<b>Booking ID:</b> ' . htmlspecialchars($booking_id) . '<br>' .
            '<b>Check-in:</b> ' . htmlspecialchars($booking_data['check_in']) . '<br>' .
            '<b>Check-out:</b> ' . htmlspecialchars($booking_data['check_out']) . '<br>' .
            '<b>Total Amount:</b> Rs. ' . number_format($total, 2) . '<br><br>' .
            'Your booking has been confirmed successfully!';
        
        if (!empty($booking_pdf_content)) {
            $mail->addStringAttachment($booking_pdf_content, 'CampCeylon_Booking_' . htmlspecialchars($booking_id) . '.pdf');
        }
        if (!empty($permission_pdf_content)) {
            $mail->addStringAttachment($permission_pdf_content, 'CampCeylon_Permission_' . htmlspecialchars($booking_id) . '.pdf');
        }
        
        $mail->send();
        error_log("Email sent successfully to: " . $booking_data['email']);
    } catch (Exception $e) {
        error_log('PHPMailer Error: ' . $e->getMessage());
        // Don't fail the booking if email fails
    }

    // If we reach here, booking was successful
    // Redirect to success page with booking details
    $success_url = "booking_success.php?booking_id=" . $booking_id . "&campsite_name=" . urlencode($campsite_name) . "&total=" . $total;
    header('Location: ' . $success_url);
    exit();

} catch(PDOException $e) {
    // Log error and redirect to error page
    error_log("Booking Error: " . $e->getMessage());
    header('Location: error.html');
    exit();
} catch(Exception $e) {
    // Log error and redirect to error page
    error_log("General Error: " . $e->getMessage());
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
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../CSS/Home.css">
    <script src="../JS/Home.js"></script>
</head>
<body class="font-[Roboto] bg-[#FBFFF1] text-[#333333] scroll-smooth pt-20">

    <!-- Navbar -->
    <nav class="bg-[#4DAF4A] text-[#F0FFF4] fixed w-full top-0 z-50 transition-all duration-300" x-data="{ showNav: true, lastScrollPosition: 0 }" x-init="window.addEventListener('scroll', () => {
  if (window.pageYOffset > lastScrollPosition && window.pageYOffset > 80) {
    showNav = false;
  } else {
    showNav = true;
  }
  lastScrollPosition = window.pageYOffset;
})" :class="{ '-translate-y-full': !showNav }">
  <div class="max-w-7xl mx-auto px-4 py-3">
    <div class="flex items-center justify-between">
      <!-- Logo -->
      <div class="flex items-center space-x-3">
        <img src="../IMG/lg.png" alt="Camp Ceylon" class="w-10 h-10 rounded-full shadow-lg" />
        <span class="text-2xl font-extrabold bg-gradient-to-r from-white to-yellow-200 bg-clip-text text-transparent">
          Camp Ceylon
        </span>
      </div>

      <!-- Desktop Navigation -->
      <div class="hidden md:flex items-center space-x-8 font-['SriLankan']">
        <a href="../Home.html" class="hover:text-[#F4FFC3] transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 hover:after:w-full after:bg-[#F4FFC3] after:transition-all after:duration-300">Home</a>
        <!-- Campsites Dropdown -->
        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
          <button @click="open = !open" class="hover:text-[#F4FFC3] transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 group-hover:after:w-full after:bg-[#F4FFC3] after:transition-all after:duration-300 flex items-center gap-1">
            Campsites
            <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
          </button>
          <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-2 z-50 border border-gray-100" @click.away="open = false">
            <a href="../Campsites.html" class="block px-5 py-3 text-gray-800 hover:bg-primary/10 hover:text-primary transition-colors duration-150">Campsite Map</a>
            <a href="../Reserve.html" class="block px-5 py-3 text-gray-800 hover:bg-primary/10 hover:text-primary transition-colors duration-150">All Campsites</a>
          </div>
        </div>
        <a href="../About.html" class="hover:text-[#F4FFC3] transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 hover:after:w-full after:bg-[#F4FFC3] after:transition-all after:duration-300">About Us</a>
        <a href="../Contact.html" class="hover:text-[#F4FFC3] transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 hover:after:w-full after:bg-[#F4FFC3] after:transition-all after:duration-300">Contact</a>
      </div>

      <!-- Right Section -->
      <div class="hidden md:flex items-center space-x-4">
        <!-- Search -->
        <div class="relative w-10 h-10 bg-gray-100 rounded-full overflow-hidden transition-all duration-300 hover:w-64 focus-within:w-64 hidden md:block">
          <input 
            type="search" 
            placeholder="Search..." 
            class="absolute inset-0 w-full h-full pl-12 pr-4 bg-transparent focus:outline-none text-gray-800"
          >
          <div class="absolute top-0 left-0 w-10 h-10 flex items-center justify-center">
            <svg class="h-5 w-5 text-gray-600" xmlns="http://www.w3.org/2000/svg"
              fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1116.65 5.65a7.5 7.5 0 010 10.6z" />
            </svg>
          </div>
        </div>

        <!-- Auth Icons -->
        <div class="flex items-center space-x-3">
          <a href="#" class="text-white hover:text-secondary transition-colors duration-300 p-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </a>
          <a href="#" class="text-white hover:text-secondary transition-colors duration-300 p-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
          </a>
        </div>
      </div>

      <!-- Mobile Menu Button -->
      <button class="md:hidden text-white p-2 focus:outline-none">
        <i class="fas fa-bars text-2xl"></i>
      </button>
    </div>

    <!-- Mobile Menu -->
    <div class="md:hidden hidden">
      <div class="pt-4 pb-3 space-y-3">
        <a href="#" class="block px-4 py-2 hover:bg-secondary hover:text-dark rounded-lg transition-colors duration-200">Home</a>
        <a href="Campsites.html" class="block px-4 py-2 hover:bg-secondary hover:text-dark rounded-lg transition-colors duration-200">Campsites</a>
        <a href="About.html" class="block px-4 py-2 hover:bg-secondary hover:text-dark rounded-lg transition-colors duration-200">About Us</a>
        <a href="#contact" class="block px-4 py-2 hover:bg-secondary hover:text-dark rounded-lg transition-colors duration-200">Contact</a>
        
        <!-- Mobile Search -->
        <div class="px-4 py-2">
          <div class="relative">
            <input type="search" 
                   placeholder="Search campsites..." 
                   class="w-full px-4 py-2 rounded-lg bg-secondary/50 placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-primary">
            <button class="absolute right-3 top-1/2 -translate-y-1/2">
              <i class="fas fa-search text-primary"></i>
            </button>
          </div>
        </div>

        <!-- Mobile Auth Buttons -->
        <div class="px-4 py-2 space-y-2">
          <a href="#" class="block px-4 py-2 text-center bg-white text-primary rounded-lg hover:bg-primary hover:text-white transition-colors duration-300 font-medium">
            Login
          </a>
          <a href="#" class="block px-4 py-2 text-center bg-secondary text-primary rounded-lg hover:bg-primary hover:text-white transition-colors duration-300 font-medium">
            Register Campsite
          </a>
        </div>
      </div>
    </div>
  </div>
</nav>


    <!-- Success Message -->
    <div class="max-w-2xl mx-auto my-16 p-8 bg-white shadow-lg rounded-lg text-center">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check-circle text-green-600 text-4xl"></i>
        </div>
        
        <?php if (!empty($booking_data['campsite_name'])): ?>
            <h2 class="text-2xl font-bold mb-2 text-green-700">Campsite: <?php echo htmlspecialchars($booking_data['campsite_name']); ?></h2>
        <?php endif; ?>

        <h1 class="text-3xl font-bold mb-4">Booking Confirmed!</h1>
        <p class="text-gray-600 mb-6">Your booking has been successfully processed. We've sent a confirmation email to <?php echo htmlspecialchars($booking_data['email']); ?>.</p>
        
        <div class="bg-gray-50 p-6 rounded-lg mb-6">
            <h2 class="text-xl font-semibold mb-4">Booking Details</h2>
            <div class="space-y-2 text-left">
                <p><span class="font-medium">Booking ID:</span> #<?php echo str_pad($booking_id, 6, '0', STR_PAD_LEFT); ?></p>
                <p><span class="font-medium">Check-in:</span> <?php echo htmlspecialchars($booking_data['check_in']); ?></p>
                <p><span class="font-medium">Check-out:</span> <?php echo htmlspecialchars($booking_data['check_out']); ?></p>
                <p><span class="font-medium">Total Amount:</span> Rs. <?php echo number_format($total, 2); ?></p>
            </div>
        </div>

        <div class="space-y-4">
            <a href="../Home.html" class="inline-block bg-green-600 hover:bg-green-700 text-white py-3 px-6 rounded-lg font-medium transition-colors duration-300">
                Return to Home
            </a>
            <p class="text-sm text-gray-500">Need help? Contact our support team at support@campceylon.lk</p>
        </div>
    </div>

   <!-- Footer -->
    <footer class="bg-primary text-white relative">


<!-- Footer Content -->
<div class="max-w-7xl mx-auto px-4 pt-40 pb-12">
  <!-- Main Footer Grid -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
    <!-- Company Info -->
    <div class="space-y-4">
      <div class="flex items-center space-x-3">
        <img src="../IMG/lg.png" alt="Camp Ceylon" class="w-12 h-12 rounded-full shadow-lg" />
        <span class="text-2xl font-extrabold bg-gradient-to-r from-white to-yellow-200 bg-clip-text text-transparent">
          Camp Ceylon
        </span>
      </div>
      <p class="text-gray-200 leading-relaxed">Your gateway to Sri Lanka's finest camping experiences. Discover nature's beauty with us.</p>
    </div>

    <!-- Quick Links -->
    <div class="space-y-4">
      <h3 class="text-xl font-bold text-white">Quick Links</h3>
      <ul class="grid grid-cols-2 gap-2">
        <li><a href="#" class="text-gray-200 hover:text-secondary transition-colors duration-200">Home</a></li>
        <li><a href="About.html" class="text-gray-200 hover:text-secondary transition-colors duration-200">About Us</a></li>
        <li><a href="Campsites.html" class="text-gray-200 hover:text-secondary transition-colors duration-200">Campsites</a></li>
        <li><a href="#contact" class="text-gray-200 hover:text-secondary transition-colors duration-200">Contact</a></li>
        <li><a href="#" class="text-gray-200 hover:text-secondary transition-colors duration-200">Privacy Policy</a></li>
        <li><a href="#" class="text-gray-200 hover:text-secondary transition-colors duration-200">Terms of Service</a></li>
      </ul>
    </div>

    <!-- Contact Info -->
    <div class="space-y-4">
      <h3 class="text-xl font-bold text-white">Contact Us</h3>
      <div class="space-y-3">
        <p class="text-gray-200 flex items-center gap-2">
          <i class="fas fa-phone-alt"></i>
          (+94) 71 234 5678
        </p>
        <p class="text-gray-200 flex items-center gap-2">
          <i class="fas fa-envelope"></i>
          info@campceylon.lk
        </p>
        <p class="text-gray-200 flex items-center gap-2">
          <i class="fas fa-map-marker-alt"></i>
          Colombo, Sri Lanka
        </p>
      </div>
    </div>
  </div>

  <!-- Social Media Icons -->
  <div class="flex justify-end space-x-4 mb-8">
    <a href="#" class="w-10 h-10 rounded-full bg-[#1877F2] flex items-center justify-center hover:scale-110 transition-transform duration-200">
      <i class="fab fa-facebook-f text-white text-xl"></i>
    </a>
    <a href="#" class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#833AB4] via-[#FD1D1D] to-[#F77737] flex items-center justify-center hover:scale-110 transition-transform duration-200">
      <i class="fab fa-instagram text-white text-xl"></i>
    </a>
    <a href="#" class="w-10 h-10 rounded-full bg-[#1DA1F2] flex items-center justify-center hover:scale-110 transition-transform duration-200">
      <i class="fab fa-twitter text-white text-xl"></i>
    </a>
    <a href="#" class="w-10 h-10 rounded-full bg-black flex items-center justify-center hover:scale-110 transition-transform duration-200">
      <i class="fab fa-tiktok text-white text-xl"></i>
    </a>
  </div>

  <!-- Bottom Bar -->
  <div class="pt-8 border-t border-green-600">
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
      <p class="text-gray-200">&copy; 2025 Camp Ceylon. All rights reserved.</p>
      <div class="flex gap-6">
        <a href="#" class="text-gray-200 hover:text-secondary transition-colors duration-200 text-sm">Privacy Policy</a>
        <a href="#" class="text-gray-200 hover:text-secondary transition-colors duration-200 text-sm">Terms of Service</a>
        <a href="#" class="text-gray-200 hover:text-secondary transition-colors duration-200 text-sm">Cookie Policy</a>
      </div>
    </div>
  </div>
</div>
</footer>

<!-- Add these floating buttons before the closing body tag -->
<!-- WhatsApp Floating Button -->
<a href="https://wa.me/94719950942" target="_blank"
 class="fixed bottom-6 right-6 bg-primary text-white p-4 rounded-full shadow-lg hover:bg-dark transition transform hover:scale-110 z-50">
<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
  <path d="M12 0C5.373 0 0 5.373 0 12a11.94 11.94 0 001.671 6.005L0 24l6.292-1.654A11.944 11.944 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zM6.545 17.455l.34-.2c.882-.52 1.843-.946 2.87-1.276.285-.09.523-.17.814-.245.331-.084.7-.127 1.075-.127.648 0 1.253.11 1.815.33.507.2.993.454 1.457.76.383.242.73.516 1.04.83.308.31.58.658.81 1.04.22.387.333.8.333 1.23 0 .374-.043.743-.127 1.075a11.667 11.667 0 01-.245.814c-.33 1.026-.756 1.987-1.276 2.87l-.2.34-4.58 1.2-1.2-4.58zm10.91-4.91c-.333.167-.767.083-1.09-.25l-1.83-1.83c-.367-.367-.9-.45-1.36-.2l-2.63 1.36c-.183.093-.37.14-.56.14-.22 0-.433-.053-.63-.16a5.055 5.055 0 01-2.34-2.34c-.106-.2-.16-.41-.16-.63 0-.19.046-.377.14-.56l1.36-2.63c.25-.467.167-1-.2-1.36l-1.83-1.83c-.333-.333-.417-.767-.25-1.09A9.972 9.972 0 0112 2c5.523 0 10 4.477 10 10 0 2.078-.636 4.002-1.725 5.59z"/>
</svg>
</a>

<!-- Scroll to Top Button -->
<button 
x-data="{ showButton: false }"
x-init="window.addEventListener('scroll', () => { showButton = window.pageYOffset > 300 })"
x-show="showButton"
@click="window.scrollTo({top: 0, behavior: 'smooth'})"
class="fixed bottom-6 left-6 z-50 bg-white border border-primary text-primary hover:bg-primary hover:text-white rounded-full p-3 shadow-lg transition-all duration-300 transform hover:scale-110"
style="display: none;"
>
<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
</svg>
</button>


</body>
</html> 