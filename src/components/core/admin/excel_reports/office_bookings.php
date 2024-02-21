<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

$sql = "SELECT bookings.book_ref_number, bookings.status, CONCAT(office_users.first_name, ' ', office_users.last_name), office_users.office_name, 
            bookings.event_name, bookings.venue_name, bookings.start_date, bookings.end_date, bookings.start_time,
            bookings.end_time, bookings.headcount, bookings.transaction_date
            FROM bookings
            INNER JOIN office_users ON bookings.office_id = office_users.office_id
            WHERE bookings.role = 'office-head'";

$stmt = $pdo->query($sql);

if ($stmt->rowCount() > 0) {
  // Set headers for CSV download
    header("Content-type: text/csv");
    header("Content-Disposition: attachment; filename=office-bookings.csv");
    header("Pragma: no-cache");
    header("Expires: 0");

  // Output CSV file content
    $output = fopen("php://output", "w");

    // Output header
    fputcsv($output, array(
        "Reference Number",
        "Booking Status",
        "Renter Name",
        "Office Name",
        "Event Name",
        "Venue",
        "Start Date",
        "End Date",
        "Start Time",
        "End Time",
        "No. of attendies",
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



