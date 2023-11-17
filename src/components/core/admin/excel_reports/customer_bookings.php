<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

$sql = "SELECT bookings.booking_id, bookings.status, customers.first_name, customers.last_name,
            customer_requests.event_name, customer_requests.venue_name, customer_requests.event_started, 
            customer_requests.event_ended, bookings.totalPaymentFee, bookings.paymentStatus, bookings.transaction_date
            FROM bookings
            INNER JOIN customers ON bookings.customer_id = customers.customer_id
            INNER JOIN customer_requests ON bookings.customerRequest_id = customer_requests.request_id
            WHERE bookings.role = 'outsider-renter'";

$stmt = $pdo->query($sql);

if ($stmt->rowCount() > 0) {
  // Set headers for CSV download
    header("Content-type: text/csv");
    header("Content-Disposition: attachment; filename=customer-bookings.csv");
    header("Pragma: no-cache");
    header("Expires: 0");

  // Output CSV file content
    $output = fopen("php://output", "w");

    // Output header
    fputcsv($output, array(
        "Booking ID",
        "Booking Status",
        "First Name",
        "Last Name",
        "Event Name",
        "Venue",
        "Event Start",
        "Event End",
        "Total Amount",
        "Payment Status",
        "Transaction Date"
    ));

    // Output data
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, $row);
    }

    fclose($output);
} else {
    echo "No booking records found.";
    
}

$pdo = null; // Close the connection



