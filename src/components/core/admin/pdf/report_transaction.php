<?php
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

// Include the TCPDF library
require_once(__DIR__ . '/../../../../../vendor/tcpdf/tcpdf.php');

// Create a new TCPDF instance
$pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set metadata for the PDF
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle('Commercial Invoice');

// Add a new page
$pdf->AddPage();

// Set font for the PDF
$pdf->SetFont('helvetica', '', 11);

// Define your company name and address
$companyName = 'Your Company Name';
$companyAddress = '123 Company Address, City, Country';

// Add your company name and address to the top center
$pdf->Cell(0, 10, $companyName, 0, 1, 'C');
$pdf->Cell(0, 10, $companyAddress, 0, 1, 'C');

// Add a logo to the upper left (replace 'logo.png' with your actual logo file)
$logo = 'path/to/your/logo.png'; // Set the path to your logo
$pdf->Image($logo, 10, 15, 60, 15, 'PNG');

// Query the database to fetch data
$sql = "SELECT * FROM bookings ORDER BY transaction_date ASC";
$query = $pdo->query($sql);

$rows = $query->fetchAll(PDO::FETCH_ASSOC);

// Create a column layout for the data
$pdf->SetY(60); // Adjust the Y position for your layout

foreach ($rows as $row) {
    $pdf->Cell(0, 10, 'Customer Name: ' . $row['customer_id'], 0, 1, 'R');
    $pdf->Cell(0, 10, 'Reference Number: ' . $row['reference_number'], 0, 1, 'R');
    $pdf->Cell(0, 10, 'Booking ID: ' . $row['booking_id'], 0, 1, 'L');
    $pdf->Cell(0, 10, 'Department ID: ' . $row['department_id'], 0, 1, 'L');
    $pdf->Cell(0, 10, 'Total Payment Fee: ' . $row['totalPaymentFee'], 0, 1, 'L');
    $pdf->Cell(0, 10, 'Payment Type: ' . $row['paymentType'], 0, 1, 'L');
    $pdf->Cell(0, 10, 'Payment Status: ' . $row['paymentStatus'], 0, 1, 'L');
    $pdf->Cell(0, 10, 'Status: ' . $row['status'], 0, 1, 'L');
    $pdf->Cell(0, 10, 'Transaction Date: ' . $row['transaction_date'], 0, 1, 'L');
    
    $pdf->Ln(); // Add some space between entries
}

// Output the PDF to the browser for display ('I' means inline display)
$pdf->Output('Commercial_Invoice.pdf', 'I');
