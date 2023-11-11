<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

// Retrieve booking data
$sql = "SELECT booking_id, deptRequest_id, department_id,status, 
transaction_date FROM bookings; WHERE department_id IS NOT NULL";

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
        "Department Request ID",
        "Department ID",
        "Booking Status",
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



