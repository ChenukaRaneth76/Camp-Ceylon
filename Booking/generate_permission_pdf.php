<?php
// Enhanced permission PDF generation with better error handling and PHP 8.3 compatibility
try {
    // Clear any output buffer to prevent PDF corruption
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    require_once '../libs/tcpdf/tcpdf.php';
    
    // Use real booking data
    $booking_data = $booking_data ?? [];
    $permission_data = [
        'department' => 'Department of Wildlife Conservation',
        'address' => '811A, Jayanthipura Road, Battaramulla.',
        'date' => date('Y-m-d'),
        'booking_id' => $booking_data['booking_id'] ?? '',
        'guest_name' => $booking_data['full_name'] ?? '',
        'guest_address' => $booking_data['address'] ?? '',
        'campsite' => ($booking_data['campsite_name'] ?? '') . ' Facility',
        'ref_no' => $booking_data['booking_id'] ?? '',
        'num_guests' => ($booking_data['local_adults'] ?? 0) + ($booking_data['foreign_adults'] ?? 0),
        'num_children' => $booking_data['children'] ?? 0,
        'check_in' => $booking_data['check_in'] ?? '',
        'check_out' => $booking_data['check_out'] ?? '',
        'amount' => $total ?? 0.00,
        'amount_words' => '', // You can add a function to convert to words if needed
        'note' => 'Please note that you have to enter the Campsite at least before 4.00 pm on the date of entry.',
        'signature_img' => '../IMG/signature.png',
        'sign_name' => 'Director General',
        'sign_title' => 'Department of Wildlife Conservation',
    ];

    // Create new PDF document with proper settings for PHP 8.3
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
    // Set document information
    $pdf->SetCreator('Camp Ceylon');
    $pdf->SetAuthor('Camp Ceylon');
    $pdf->SetTitle('Permission Document - Camp Ceylon');
    $pdf->SetSubject('Permission Document');
    
    // Set margins
    $pdf->SetMargins(20, 30, 20);
    $pdf->SetHeaderMargin(5);
    $pdf->SetFooterMargin(10);
    
    // Add a page
    $pdf->AddPage();

    // Header
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, $permission_data['department'], 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Cell(0, 7, $permission_data['address'], 0, 1, 'C');
    $pdf->Ln(2);
    $pdf->SetFont('helvetica', '', 10);
    $pdf->Cell(0, 7, 'Date: ' . $permission_data['date'], 0, 1, 'R');
    $pdf->Ln(2);

    // Booking Info
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Cell(0, 7, 'Ref No: ' . $permission_data['ref_no'], 0, 1, 'L');
    $pdf->Cell(0, 7, $permission_data['guest_name'], 0, 1, 'L');
    $pdf->MultiCell(0, 7, $permission_data['guest_address'], 0, 'L');
    $pdf->Ln(2);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 8, $permission_data['campsite'] . ' [Ref No: ' . $permission_data['ref_no'] . ']', 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Ln(2);

    // Body
    $body = "Dear Sir/Madam,\n\n";
    $body .= "With reference to your application dated {$permission_data['date']}, I have the honor to inform you that the above Facility is reserved for you and {$permission_data['num_guests']} Others ({$permission_data['num_children']} children additional) of your party from {$permission_data['check_in']} to {$permission_data['check_out']}.\n";
    $body .= "A receipt for Rs. " . number_format($permission_data['amount'], 2) . " ({$permission_data['amount_words']}) is annexed/handed to you.\n\n";
    $body .= $permission_data['note'] . "\n\n";
    $pdf->MultiCell(0, 7, $body, 0, 'L');

    // Signature
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Cell(0, 7, 'Thanking you,', 0, 1, 'L');
    $pdf->Ln(10);
    
    // Add signature image
    $signature_path = '../IMG/signature.png';
    if (file_exists($signature_path)) {
        $pdf->Image($signature_path, 15, $pdf->GetY(), 40, 0, 'PNG');
    }
    
    // Signature text
    $pdf->SetFont('helvetica', '', 11);
    $pdf->SetXY(60, $pdf->GetY() + 5);
    $pdf->Cell(0, 7, $permission_data['sign_name'], 0, 1, 'L');
    $pdf->SetXY(60, $pdf->GetY());
    $pdf->Cell(0, 7, $permission_data['sign_title'], 0, 1, 'L');

    // Output PDF as string (for email attachment or download)
    $permission_pdf_content = $pdf->Output('', 'S');
    
} catch (Exception $e) {
    // If PDF generation fails, create a simple text version
    error_log("Permission PDF Generation failed: " . $e->getMessage());
    
    $permission_pdf_content = "PERMISSION DOCUMENT\n";
    $permission_pdf_content .= "==================\n\n";
    $permission_pdf_content .= "Department: Department of Wildlife Conservation\n";
    $permission_pdf_content .= "Date: " . date('Y-m-d') . "\n";
    $permission_pdf_content .= "Ref No: " . ($booking_data['booking_id'] ?? 'Not Set') . "\n";
    $permission_pdf_content .= "Guest: " . ($booking_data['full_name'] ?? 'Not Set') . "\n";
    $permission_pdf_content .= "Campsite: " . ($booking_data['campsite_name'] ?? 'Not Set') . "\n";
    $permission_pdf_content .= "Check-in: " . ($booking_data['check_in'] ?? 'Not Set') . "\n";
    $permission_pdf_content .= "Check-out: " . ($booking_data['check_out'] ?? 'Not Set') . "\n";
    $permission_pdf_content .= "\nPermission granted for camping at the specified facility.";
} 