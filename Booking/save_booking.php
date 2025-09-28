<?php
session_start();

// Debug: Log all POST data received
error_log("save_booking.php - POST data received: " . print_r($_POST, true));

// Check if booking data exists
if (!isset($_POST['booking_data']) || !isset($_POST['payment_method'])) {
    // Debug: Log what we received
    error_log("save_booking.php - Missing required POST data");
    error_log("booking_data exists: " . (isset($_POST['booking_data']) ? 'YES' : 'NO'));
    error_log("payment_method exists: " . (isset($_POST['payment_method']) ? 'YES' : 'NO'));
    error_log("total_amount exists: " . (isset($_POST['total_amount']) ? 'YES' : 'NO'));
    error_log("campsite_name exists: " . (isset($_POST['campsite_name']) ? 'YES' : 'NO'));
    
    header('Location: error.html');
    exit();
}

// Decode booking data
$booking_data = json_decode($_POST['booking_data'], true);
$payment_method = $_POST['payment_method'];

// Debug: Log the decoded data
error_log("save_booking.php - Decoded booking_data: " . print_r($booking_data, true));
error_log("save_booking.php - Payment method: " . $payment_method);

// Check if JSON decode was successful
if (json_last_error() !== JSON_ERROR_NONE) {
    error_log("save_booking.php - JSON decode error: " . json_last_error_msg());
    error_log("save_booking.php - Raw booking_data: " . $_POST['booking_data']);
    header('Location: error.html');
    exit();
}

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
        include 'generate_booking_pdf.php';
        // The PDF content is now in $booking_pdf_content variable
    } catch (Exception $e) {
        error_log("PDF Generation Error (Booking): " . $e->getMessage());
        $booking_pdf_content = '';
    }
    
    try {
        // Generate permission PDF
        include 'generate_permission_pdf.php';
        // The PDF content is now in $permission_pdf_content variable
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
    // Clear any output buffer before redirect
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    // Redirect to success page with booking details
    $success_url = "booking_success.php?booking_id=" . $booking_id . "&campsite_name=" . urlencode($campsite_name) . "&total=" . $total;
    header('Location: ' . $success_url);
    exit();

} catch(PDOException $e) {
    // Log error and redirect to error page with more details
    error_log("Booking Error: " . $e->getMessage());
    error_log("Booking Data: " . print_r($booking_data, true));
    
    // Store error details in session for debugging
    session_start();
    $_SESSION['booking_error'] = $e->getMessage();
    $_SESSION['booking_data'] = $booking_data;
    
    header('Location: error.html');
    exit();
} catch(Exception $e) {
    // Log error and redirect to error page with more details
    error_log("General Error: " . $e->getMessage());
    error_log("Booking Data: " . print_r($booking_data, true));
    
    // Store error details in session for debugging
    session_start();
    $_SESSION['booking_error'] = $e->getMessage();
    $_SESSION['booking_data'] = $booking_data;
    
    // Clear any output buffer before redirect
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    header('Location: error.html');
    exit();
}
?> 