<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

$sql = "SELECT bookings.booking_id, customers.first_name, customers.last_name,
            customer_requests.event_name, customer_requests.venue_name, customer_requests.event_duration, 
            customer_requests.venueTotal_fee, customer_requests.totalEquipmentFee, bookings.totalPaymentFee,
            bookings.paymentType, gcashPayment.reference_number, bookings.paymentStatus, bookings.transaction_date
            FROM bookings
            INNER JOIN customers ON bookings.customer_id = customers.customer_id
            INNER JOIN customer_requests ON bookings.customerRequest_id = customer_requests.request_id
            INNER JOIN gcashPayment ON bookings.booking_id = gcashPayment.booking_id
            WHERE bookings.role = 'outsider-renter' AND bookings.paymentType = 'GCash';";

$stmt = $pdo->query($sql);

if ($stmt->rowCount() > 0) {
  // Set headers for CSV download
    header("Content-type: text/csv");
    header("Content-Disposition: attachment; filename=GCashPayments.csv");
    header("Pragma: no-cache");
    header("Expires: 0");

  // Output CSV file content
    $output = fopen("php://output", "w");

    // Output header
    fputcsv($output, array(
        "Booking ID",
        "First Name",
        "Last Name",
        "Event Name",
        "Venue",
        "Event Duration (hr/s)",
        "Venue Fee",
        "Equipment Fee",
        "Total Payment Fee",
        "Payment Type",
        "Gcash Ref. Number",
        "Payment Status",
        "Transaction Date"
    ));

    // Output data
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, $row);
    }

    fclose($output);
} else {
    echo "No records found.";
    
}

$pdo = null; // Close the connection



