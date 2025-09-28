<?php
// Enhanced PDF generation with better error handling and PHP 8.3 compatibility
try {
    // Clear any output buffer to prevent PDF corruption
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    require_once '../libs/tcpdf/tcpdf.php';
    
    // Example booking data (replace with real data when including this script)
    // Ensure all required fields are set to avoid warnings
    $booking_data = $booking_data ?? [];
    $booking_data['campsite_name'] = $booking_data['campsite_name'] ?? '';
    $booking_data['full_name'] = $booking_data['full_name'] ?? '';
    $booking_data['check_in'] = $booking_data['check_in'] ?? '';
    $booking_data['check_out'] = $booking_data['check_out'] ?? '';
    $booking_data['booking_id'] = $booking_data['booking_id'] ?? '';
    $booking_data['email'] = $booking_data['email'] ?? '';
    $booking_data['id_number'] = $booking_data['id_number'] ?? '';
    $total = $total ?? 0.00;

    // Create new PDF document with proper settings for PHP 8.3
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
    // Set document information
    $pdf->SetCreator('Camp Ceylon');
    $pdf->SetAuthor('Camp Ceylon');
    $pdf->SetTitle('Booking Confirmation - Camp Ceylon');
    $pdf->SetSubject('Booking Confirmation');
    
    // Set margins
    $pdf->SetMargins(20, 30, 20);
    $pdf->SetHeaderMargin(5);
    $pdf->SetFooterMargin(10);
    
    // Add a page
    $pdf->AddPage();

    // Add logo at the top
    $logo_path = '../IMG/logo.png';
    if (file_exists($logo_path)) {
        $pdf->Image($logo_path, 15, 10, 25, 0, 'PNG');
    }
    
    // Company name next to logo
    $pdf->SetFont('helvetica', 'B', 20);
    $pdf->SetXY(45, 15);
    $pdf->Cell(0, 15, 'Camp Ceylon', 0, 1, 'L', 0, '', 0);
    
    // Title
    $pdf->SetFont('helvetica', 'B', 18);
    $pdf->Cell(0, 15, 'BOOKING CONFIRMATION', 0, 1, 'C', 0, '', 0);
    $pdf->Ln(5);
    
    // Campsite Name
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, strtoupper($booking_data['campsite_name'] ?: 'Campsite'), 0, 1, 'C', 0, '', 0);
    $pdf->Ln(10);

    // Booking Details
    $html = '<h3 style="color:#007f13; margin-bottom:10px;">Campsite: ' . htmlspecialchars($booking_data['campsite_name'] ?: 'Campsite Not Set') . '</h3>';
    $html .= '<table cellpadding="8" cellspacing="0" style="border-collapse:collapse; width:100%; font-size:13px;">';
    $html .= '<tr style="background-color:#F4FFC3; color:#333;">'
        .'<th style="border:1px solid #b2d8b2; text-align:left;">Field</th>'
        .'<th style="border:1px solid #b2d8b2; text-align:left;">Details</th>'
        .'</tr>';
    $html .= '<tr><td style="border:1px solid #b2d8b2;"><b>Booking ID</b></td><td style="border:1px solid #b2d8b2;">' . htmlspecialchars($booking_data['booking_id'] ?: 'Not Set') . '</td></tr>';
    $html .= '<tr style="background-color:#f9fff4;"><td style="border:1px solid #b2d8b2;"><b>Name</b></td><td style="border:1px solid #b2d8b2;">' . htmlspecialchars($booking_data['full_name']) . '</td></tr>';
    $html .= '<tr><td style="border:1px solid #b2d8b2;"><b>ID Number</b></td><td style="border:1px solid #b2d8b2;">' . htmlspecialchars($booking_data['id_number']) . '</td></tr>';
    $html .= '<tr style="background-color:#f9fff4;"><td style="border:1px solid #b2d8b2;"><b>Email</b></td><td style="border:1px solid #b2d8b2;">' . htmlspecialchars($booking_data['email']) . '</td></tr>';
    $html .= '<tr><td style="border:1px solid #b2d8b2;"><b>Check-in</b></td><td style="border:1px solid #b2d8b2;">' . htmlspecialchars($booking_data['check_in']) . '</td></tr>';
    $html .= '<tr style="background-color:#f9fff4;"><td style="border:1px solid #b2d8b2;"><b>Check-out</b></td><td style="border:1px solid #b2d8b2;">' . htmlspecialchars($booking_data['check_out']) . '</td></tr>';
    $html .= '<tr><td style="border:1px solid #b2d8b2;"><b>Total Amount</b></td><td style="border:1px solid #b2d8b2; color:#007f13;"><b>Rs. ' . number_format($total, 2) . '</b></td></tr>';
    $html .= '</table>';
    
    // Write HTML content
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Ln(15);

    // Add signature
    $signature_path = '../IMG/signature.png';
    if (file_exists($signature_path)) {
        $pdf->Image($signature_path, 15, $pdf->GetY(), 40, 0, 'PNG');
    }
    
    // Signature text
    $pdf->SetFont('helvetica', '', 10);
    $pdf->SetXY(60, $pdf->GetY() + 5);
    $pdf->Cell(0, 10, 'Authorized by Camp Ceylon', 0, 1, 'L', 0, '', 0);
    $pdf->SetXY(60, $pdf->GetY());
    $pdf->Cell(0, 10, 'Thank you for booking with Camp Ceylon!', 0, 1, 'L', 0, '', 0);

    // Output PDF as string (for email attachment)
    $booking_pdf_content = $pdf->Output('', 'S');
    
} catch (Exception $e) {
    // If PDF generation fails, create a simple text version
    error_log("PDF Generation failed: " . $e->getMessage());
    
    $booking_pdf_content = "BOOKING CONFIRMATION\n";
    $booking_pdf_content .= "==================\n\n";
    $booking_pdf_content .= "Campsite: " . ($booking_data['campsite_name'] ?? 'Not Set') . "\n";
    $booking_pdf_content .= "Booking ID: " . ($booking_data['booking_id'] ?? 'Not Set') . "\n";
    $booking_pdf_content .= "Name: " . ($booking_data['full_name'] ?? 'Not Set') . "\n";
    $booking_pdf_content .= "Total Amount: Rs. " . number_format($total ?? 0, 2) . "\n";
    $booking_pdf_content .= "\nThank you for booking with Camp Ceylon!";
} 