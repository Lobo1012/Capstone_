<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

$sql = "SELECT bookings.book_ref_number, bookings.status, CONCAT(customers.first_name, ' ', customers.last_name),
            bookings.event_name, bookings.venue_name, bookings.start_date, bookings.end_date, bookings.start_time,
            bookings.end_time, bookings.headcount, bookings.totalPaymentFee, 
            bookings.paymentStatus, bookings.transaction_date
            FROM bookings
            INNER JOIN customers ON bookings.customer_id = customers.customer_id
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
        "Reference Number",
        "Booking Status",
        "Renter Name",
        "Event Name",
        "Venue",
        "Start Date",
        "End Date",
        "Start Time",
        "End Time",
        "No. of Attendies",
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
    echo "No records found.";
    
}

$pdo = null; // Close the connection



