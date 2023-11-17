<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

$sql = "SELECT customer_requests.request_id, customers.first_name, customers.last_name,
            customer_requests.event_name, customer_requests.organization, customer_requests.event_type, 
            customer_requests.venue_name, customer_requests.event_started, customer_requests.event_ended,
            customer_requests.event_duration, customer_requests.venueTotal_fee, customer_requests.equipments,
            customer_requests.totalEquipmentFee, customer_requests.totalPaymentFee, customer_requests.status,
            customer_requests.time_requested
            FROM customer_requests
            INNER JOIN customers ON customer_requests.customer_id = customers.customer_id";

$stmt = $pdo->query($sql);

if ($stmt->rowCount() > 0) {
  // Set headers for CSV download
    header("Content-type: text/csv");
    header("Content-Disposition: attachment; filename=customer-requests.csv");
    header("Pragma: no-cache");
    header("Expires: 0");

  // Output CSV file content
    $output = fopen("php://output", "w");

    // Output header
    fputcsv($output, array(
        "Request ID",
        "First Name",
        "Last Name",
        "Event Name",
        "Organization",
        "Event Type",
        "Venue",
        "Event Start",
        "Event End",
        "Event Duration (Hr/s)",
        "Venue Total Fee",
        "Equipments",
        "Equipments Fee",
        "Total Amount",
        "Request Status",
        "Time Requested"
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



