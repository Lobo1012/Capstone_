<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/approval_validate.php';
require_once __DIR__ . '/approval.php';

// Create approval request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $organization = $_POST['organization'];
    $venue = $_POST['venue'];
    $purpose = $_POST['purpose'];

    // Validate user input and check for request errors.
    $approval_error = approvalValidate($organization, $purpose);

    if ($approval_error > 0) {
        // Redirect to the request page with an error message.
        messageRedirect(strval($approval_error), '../../../../customers/request.php');
    } else {
        try {
            // Attempt to create a request if validation passes.
            $success = createApprovalRequest($pdo, $organization, $venue, $purpose);

            if ($success === true) {
                // Redirect to the login page after successful registration.
                redirect('../../../../customers/request.php');
            }
        } catch(Exception $e) {
            // throw and error message if the request fails.
            throw new Exception('Request Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}