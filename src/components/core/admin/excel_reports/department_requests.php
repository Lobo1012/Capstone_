<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

$sql = "SELECT department_requests.request_id, department_users.first_name, department_users.last_name, department_users.department_name,
            department_requests.event_name, department_requests.organization, department_requests.event_type, 
            department_requests.venue_name, department_requests.event_started, department_requests.event_ended,
            department_requests.equipments,department_requests.status, department_requests.time_requested
            FROM department_requests
            INNER JOIN department_users ON department_requests.department_id = department_users.department_id";

$stmt = $pdo->query($sql);

if ($stmt->rowCount() > 0) {
  // Set headers for CSV download
    header("Content-type: text/csv");
    header("Content-Disposition: attachment; filename=department-requests.csv");
    header("Pragma: no-cache");
    header("Expires: 0");

  // Output CSV file content
    $output = fopen("php://output", "w");

    // Output header
    fputcsv($output, array(
        "Request ID",
        "First Name",
        "Last Name",
        "Department",
        "Event Name",
        "Organization",
        "Event Type",
        "Venue",
        "Event Start",
        "Event End",
        "Equipments",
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



