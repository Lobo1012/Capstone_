<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/approval.php';

// Dissapproving request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reject_id = (int)$_POST['reject_id'];
    $approver_id = (int)$_SESSION['appprover_id'];

    try {
        // Attempt to dissapprove a request.
        $success = rejectCustomerRequest($pdo, $reject_id, $approver_id);

        if ($success === true) {
            // Redirect back to the request approval page if rejecting success.;
            redirectWithMessage('data_success', 'Request Rejected!', '../../../../../approver/customer_requests.php');
        }
    } catch(Exception $e) {
        // throw and error message if rejecting request fails.
        throw new Exception('Rejecting Request Failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}