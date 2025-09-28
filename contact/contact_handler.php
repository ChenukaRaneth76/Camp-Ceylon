<?php
// Disable error reporting to prevent HTML output
error_reporting(0);
ini_set('display_errors', 0);

// Include PHPMailer at the top level
require_once '../libs/PHPMailer/src/Exception.php';
require_once '../libs/PHPMailer/src/PHPMailer.php';
require_once '../libs/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit();
}

// Include database connection
require_once '../SQL/db_connect.php';

try {
    $conn = db_connect();
    if (!$conn) {
        throw new Exception('Database connection failed');
    }
    
    // Validate required fields
    $required_fields = ['first_name', 'last_name', 'email', 'subject', 'message'];
    $errors = [];
    
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
        }
    }
    
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'error' => implode(', ', $errors)]);
        exit();
    }
    
    // Sanitize input
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'error' => 'Invalid email address']);
        exit();
    }
    
    // Insert into database
    $stmt = $conn->prepare("INSERT INTO contact_messages (first_name, last_name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('sssss', $first_name, $last_name, $email, $subject, $message);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to save message to database');
    }
    
    $message_id = $conn->insert_id;
    
    // Send email
    $email_sent = sendContactEmail($first_name, $last_name, $email, $subject, $message, $message_id);
    
    if ($email_sent) {
        echo json_encode([
            'success' => true,
            'message' => 'Thank you for your message! We will get back to you soon.',
            'message_id' => $message_id
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'message' => 'Your message has been received. We will get back to you soon.',
            'message_id' => $message_id
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'An error occurred while processing your request. Please try again later.'
    ]);
}

/**
 * Send real email using PHPMailer
 */
function sendContactEmail($first_name, $last_name, $email, $subject, $message, $message_id) {
    try {
        $mail = new PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'info.campceylon@gmail.com';
        $mail->Password   = 'ivhx bvjw lhax iciy';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Recipients
        $mail->setFrom('info.campceylon@gmail.com', 'Camp Ceylon Contact Form');
        $mail->addAddress('info.campceylon@gmail.com', 'Camp Ceylon Admin');
        $mail->addReplyTo($email, $first_name . ' ' . $last_name);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Submission - ' . $subject;
        
        $html_body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .header { background-color: #4DAF4A; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .message-box { background-color: #f9f9f9; padding: 15px; border-left: 4px solid #4DAF4A; margin: 15px 0; }
                .footer { background-color: #f0f0f0; padding: 15px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>New Contact Form Submission</h1>
                <p>Message ID: #{$message_id}</p>
            </div>
            
            <div class='content'>
                <h2>Contact Details</h2>
                <p><strong>Name:</strong> {$first_name} {$last_name}</p>
                <p><strong>Email:</strong> <a href='mailto:{$email}'>{$email}</a></p>
                <p><strong>Subject:</strong> {$subject}</p>
                <p><strong>Date:</strong> " . date('Y-m-d H:i:s') . "</p>
                
                <h2>Message</h2>
                <div class='message-box'>
                    " . nl2br(htmlspecialchars($message)) . "
                </div>
                
                <p><strong>Reply to:</strong> <a href='mailto:{$email}'>{$email}</a></p>
            </div>
            
            <div class='footer'>
                <p>This message was sent from the Camp Ceylon contact form.</p>
                <p>Please reply directly to the sender's email address.</p>
            </div>
        </body>
        </html>";
        
        $mail->Body = $html_body;
        
        $mail->AltBody = "
New Contact Form Submission - Message ID: #{$message_id}

From: {$first_name} {$last_name} <{$email}>
Subject: {$subject}
Date: " . date('Y-m-d H:i:s') . "

Message:
{$message}

Reply to: {$email}
        ";
        
        $mail->send();
        
        // Log email to file as backup
        $email_dir = '../emails';
        if (!is_dir($email_dir)) {
            mkdir($email_dir, 0755, true);
        }
        
        $email_content = "
========================================
CONTACT FORM SUBMISSION
========================================
Message ID: #{$message_id}
Date: " . date('Y-m-d H:i:s') . "
From: {$first_name} {$last_name} <{$email}>
Subject: {$subject}

Message:
{$message}

========================================
REPLY TO: {$email}
EMAIL SENT TO: info.campceylon@gmail.com
========================================
";
        
        $filename = $email_dir . '/contact_' . $message_id . '_' . date('Y-m-d_H-i-s') . '.txt';
        file_put_contents($filename, $email_content);
        
        return true;
        
    } catch (Exception $e) {
        // Fallback to file logging if email fails
        $email_dir = '../emails';
        if (!is_dir($email_dir)) {
            mkdir($email_dir, 0755, true);
        }
        
        $email_content = "
========================================
CONTACT FORM SUBMISSION (EMAIL FAILED)
========================================
Message ID: #{$message_id}
Date: " . date('Y-m-d H:i:s') . "
From: {$first_name} {$last_name} <{$email}>
Subject: {$subject}

Message:
{$message}

ERROR: {$e->getMessage()}
========================================
REPLY TO: {$email}
========================================
";
        
        $filename = $email_dir . '/contact_' . $message_id . '_' . date('Y-m-d_H-i-s') . '.txt';
        file_put_contents($filename, $email_content);
        
        return false;
    }
}
?>