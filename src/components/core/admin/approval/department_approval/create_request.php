<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/approval_validate.php';
require_once __DIR__ . '/approval.php';

// Create approval request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $organization = $_POST['organization'];
    $venue_name = $_POST['venue_name'];
    $event_name = $_POST['event_name'];
    $event_type = $_POST['event_type'];
    $selectedEquipments = $_POST['equipments'];
    // Serialize the selected equipments into a string.
    $serializedEquipments = serializeSelectedEquipments($selectedEquipments);
    $description = $_POST['description'];
    $event_started = $_POST['event_started'];
    $event_ended = $_POST['event_ended'];
    $department_id = (int)$_SESSION['department_id'];

    // Validate user input and check for request errors.
    $error = approvalValidate($pdo, $department_id , $event_name, $organization, $description, $venue_name, $event_started, $event_ended);

    if ($error > 0) {
        // Redirect to the request page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../../department/request.php');
    } else {
        try {
            // Attempt to create a request if validation passes.
            $success = createDepartmentRequest($pdo, $department_id, $event_name, $organization, $description, $event_type, $venue_name, $serializedEquipments, $event_started, $event_ended);

            if ($success === true) {
                // Calculate the end time for the countdown (172800 seconds = 48 hours).
                $countdown_end_time = time() + 172800;
                
                // Set the session variable for the countdown end time.
                // $_SESSION['countdown_end_time'] = $countdown_end_time;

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