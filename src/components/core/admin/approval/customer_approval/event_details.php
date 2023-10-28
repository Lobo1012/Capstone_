<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';

// Get the event details.
$query = "SELECT * FROM `customer_request` WHERE `approval_token` LIKE ".$_POST['value']." LIMIT 1";
$statement = $pdo->prepare($query);
$statement->execute([$_POST['value']]);

if ($statement->rowCount() > 0) {
    $eventDetails = $statement->fetch(PDO::FETCH_ASSOC);

    $response = [
        'status' => true,
        'eventDetails' => $eventDetails,
    ];

    echo json_encode($response);
} else {
    $response = [
        'status' => false,
        'message' => 'No event found.',
    ];

    echo json_encode($response);
}

// Close the MySQL connection.
$pdo = null;

?>
