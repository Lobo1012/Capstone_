<?php

require_once __DIR__ . '/../../functions/session.php';

require_once __DIR__ . '/../../functions/redirect.php';

require_once __DIR__ . '/../../../../database/conn.php';

require_once('../../../../../vendor/tcpdf/tcpdf.php');

if (isset($_GET["booking_id"]) && isset($_GET["customer_id"]) && isset($_GET["request_id"])) {

    $booking_id = $_GET['booking_id'];
    $customer_id = $_GET['customer_id'];
    $request_id = $_GET['request_id'];

    $sql = "SELECT bookings.*, customers.first_name, customers.last_name, customers.email, customers.phone, customers.address, 
            customer_requests.event_name, customer_requests.venueTotal_fee,
            customer_requests.organization, customer_requests.description, customer_requests.event_type, customer_requests.event_duration,
            customer_requests.venue_name, customer_requests.event_started, customer_requests.event_ended, customer_requests.totalEquipmentFee,
            customer_requests.equipments, customer_requests.time_requested, customer_requests.approver_id    
            FROM bookings
            INNER JOIN customers ON bookings.customer_id = customers.customer_id
            INNER JOIN customer_requests ON bookings.customerRequest_id = customer_requests.request_id
            WHERE bookings.booking_id = :booking_id and bookings.customer_id = :customer_id and bookings.customerRequest_id= :request_id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':booking_id', $booking_id);
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->bindParam(':request_id', $request_id);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        redirect('../../../../../src/customer/booking.php');
    }

    $pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetTitle('Transaction Receipt');

    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 11);

    $currentDate = date("Y-m-d H:i:s"); // Get the current date and time
    $pdf->Cell(0, 10, 'Date: ' . $currentDate, 0, 1, 'R'); // Display the current date

    $pdf->Cell(0, 10, 'VENUE RESERVATION TRANSACTION RECEIPT', 0, 1, 'C');

    $pdf->Cell(35, 10, '', 0, 0);
    $pdf->Cell(155, 10, '', 0, 1);

    $pdf->Cell(0, 10, 'CUSTOMER INFORMATION', 1, 1, 'C');

    $pdf->Cell(35, 10, 'Customer Name:', 1, 0);
    $pdf->Cell(60, 10, $row['first_name'] . ' ' . $row['last_name'], 1, 0);

    $pdf->Cell(40, 10, 'Email:', 1, 0);
    $pdf->Cell(55, 10, $row['email'], 1, 1);

    $pdf->Cell(35, 10, 'Phone Number:', 1, 0);
    $pdf->Cell(60, 10, $row['phone'], 1, 0);

    $pdf->Cell(40, 10, 'Address:', 1, 0);
    $pdf->Cell(55, 10, $row['address'], 1, 1);

    $pdf->Cell(35, 10, '', 0, 0);
    $pdf->Cell(155, 10, '', 0, 1);

    $pdf->Cell(0, 10, 'BOOKING INFORMATION', 1, 1, 'C');

    $pdf->Cell(35, 10, 'Event Name:', 1, 0);
    $pdf->Cell(60, 10, $row['event_name'], 1, 0);

    $pdf->Cell(40, 10, 'Event Duration:', 1, 0);
    $pdf->Cell(55, 10, $row['event_duration'] . ' ' . "Hr/s", 1, 1);

    $pdf->Cell(35, 10, 'Venue Name:', 1, 0);
    $pdf->Cell(60, 10, $row['venue_name'], 1, 0);

    $pdf->Cell(40, 10, 'Transaction Date:', 1, 0);
    $pdf->Cell(55, 10, $row['transaction_date'], 1, 1);

    $pdf->Cell(35, 10, 'Payment Status:', 1, 0);
    $pdf->Cell(60, 10, $row['paymentStatus'], 1, 0);

    $pdf->Cell(40, 10, 'Booking Status:', 1, 0);
    $pdf->Cell(55, 10, $row['status'], 1, 1);

    $pdf->Cell(35, 10, 'Equipments:', 1, 0);
    $pdf->Cell(155, 10, $row['equipments'], 1, 1);

    $pdf->Cell(35, 10, '', 0, 0);
    $pdf->Cell(155, 10, '', 0, 1);

    $pdf->Cell(50, 10, 'Payment Method:', 0, 0);
    $pdf->Cell(100, 10, $row['paymentType'], 0, 1);

    $pdf->Cell(50, 10, 'Total Venue Fee:', 0, 0);
    $pdf->Cell(100, 10, 'PHP' . ' ' . number_format($row['venueTotal_fee'], 2), 0, 1);

    $pdf->Cell(50, 10, 'Total Equipment Fee:', 0, 0);
    $pdf->Cell(100, 10, 'PHP' . ' ' . number_format($row['totalEquipmentFee'], 2), 0, 1);

    $pdf->Cell(50, 10, 'Total Amount Paid:', 0, 0);
    $pdf->Cell(50, 10, 'PHP' . ' ' . number_format($row['totalPaymentFee'], 2), 1, 0);

    $pdf->Output('transaction_receipt_' . $row['booking_id'] . '.pdf', 'I');
    exit;  // Ensure no further output after download
}
?>
