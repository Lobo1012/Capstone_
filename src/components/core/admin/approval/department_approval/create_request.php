<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../Database/conn.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/approval_validate.php';
require_once __DIR__ . '/approval.php';

// Create approval request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $organization = $_POST['organization'];
    $venue = $_POST['venue'];
    $purpose = $_POST['purpose'];
    $department_id = (int)$_SESSION['department_id'];

    // Validate user input and check for request errors.
    $error = approvalValidate($organization, $purpose);

    if ($error > 0) {
        // Redirect to the request page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../../department/request.php');
    } else {
        try {
            // Attempt to create a request if validation passes.
            $success = createDepartmentRequest($pdo, $organization, $venue, $purpose, $department_id);

            if ($success === true) {
                // Calculate the end time for the countdown (172800 seconds = 48 hours).
                $countdown_end_time = time() + 172800;
                
                // Set the session variable for the countdown end time.
                $_SESSION['countdown_end_time'] = $countdown_end_time;

                // Redirect to the login page after successful registration.
                redirectWithMessage('data_success', 'Request Sent!', '../../../../../department/request.php');
            }
        } catch(Exception $e) {
            // throw and error message if the request fails.
            throw new Exception('Request Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}