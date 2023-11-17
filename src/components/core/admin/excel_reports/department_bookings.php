<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

$sql = "SELECT bookings.booking_id, bookings.status, department_users.first_name, department_users.last_name,department_users.department_name, 
            department_requests.event_name, department_requests.venue_name, department_requests.event_started, 
            department_requests.event_ended, bookings.transaction_date
            FROM bookings
            INNER JOIN department_users ON bookings.department_id = department_users.department_id
            INNER JOIN department_requests ON bookings.deptRequest_id = department_requests.request_id
            WHERE bookings.role = 'department-head'";

$stmt = $pdo->query($sql);

if ($stmt->rowCount() > 0) {
  // Set headers for CSV download
    header("Content-type: text/csv");
    header("Content-Disposition: attachment; filename=department-bookings.csv");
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
        "Department",
        "Event Name",
        "Venue",
        "Event Start",
        "Event End",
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



