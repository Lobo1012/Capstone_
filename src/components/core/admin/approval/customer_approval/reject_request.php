<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/approval.php';

// Dissapproving request handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reject_id = (int)$_POST['reject_id'];
    $approver_id = (int)$_SESSION['approver_id'];

    $success = rejectCustomerRequest($pdo, $reject_id, $approver_id);

    if ($success === true) {
        redirectWithMessage('data_success', 'Customer ID ' . $reject_id . ' request rejected!', '../../../../../approver/customer_requests.php');
    }else{
        redirectWithMessage('data_error', 'Reject request failed.', '../../../../../approver/customer_requests.php');
    }
}

// Close the database connection.
$pdo = null;