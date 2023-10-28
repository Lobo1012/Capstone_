<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/approval.php';

// Approving request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $approve_id = (int)$_POST['approve_id'];
    $approver_id = (int)$_SESSION['approver_id'];

    try {
        // Attempt to approve a request.
        $success = approveCustomerRequest($pdo, $approve_id, $approver_id);

        if ($success === true) {
            // Redirect back to the request approval page if approving success.;
            redirectWithMessage('data_success', 'Customer request approved! Approval token has been sent to customer ID ' . $approve_id . '.', '../../../../../approver/customer_requests.php');
        }else{
            redirectWithMessage('data_error', 'Request approve error.', '../../../../../approver/customer_requests.php');
        }
    } catch(Exception $e) {
        // throw and error message if approving request fails.
        throw new Exception('Approving request failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}