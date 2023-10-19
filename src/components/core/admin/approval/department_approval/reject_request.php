<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/approval.php';

// Dissapproving request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $approve_id = (int)$_POST['approve_id'];
    $approver_id = (int)$_SESSION['appprover_id'];

    try {
        // Attempt to dissapprove a request.
        $success = dissapproveDepartmentRequest($pdo, $dissapprove_id, $approver_id);

        if ($success === true) {
            // Redirect back to the request approval page if dissapproving success.;
            redirectWithMessage('data_success', 'Request Rejected!', '../../../../../approver/department_requests.php');
        }
    } catch(Exception $e) {
        // throw and error message if dissapproving request fails.
        throw new Exception('Approving Request Failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}