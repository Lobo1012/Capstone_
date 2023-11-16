<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

// Retrieve booking data
$sql = "SELECT booking_id, customerRequest_id, customer_id, totalPaymentFee, paymentType, paymentStatus, 
status, transaction_date FROM bookings; WHERE role = 'outsider-renter'";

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
        "Customer Request ID",
        "Customer ID",
        "Total Payment Fee",
        "Payment Type",
        "Payment Status",
        "Booking Status",
        "Transaction Date"
    ));

    // Output data
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, $row);
    }

    fclose($output);
    exit;  // Ensure no further output after download
    // // Redirect after download
    // redirectWithMessage('data_success', 'Bookings CSV Downloaded Successfully!', "../../../../../customer/booking.php");
} else {
    echo "No booking records found.";
    
}

$pdo = null; // Close the connection



