<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

$sql = "SELECT department_id, first_name, last_name,
        department_name, email, phone, status, created_at
        FROM department_users";

$stmt = $pdo->query($sql);

if ($stmt->rowCount() > 0) {
  // Set headers for CSV download
    header("Content-type: text/csv");
    header("Content-Disposition: attachment; filename=department-accounts.csv");
    header("Pragma: no-cache");
    header("Expires: 0");

  // Output CSV file content
    $output = fopen("php://output", "w");

    // Output header
    fputcsv($output, array(
        "Department ID",
        "First Name",
        "Last Name",
        "Department",
        "Email",
        "Phone",
        "Status",
        "Time Created"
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



