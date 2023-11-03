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
    $description = $_POST['description'];
    $event_started = $_POST['event_started'];
    $event_ended = $_POST['event_ended'];
    $selectedEquipments = $_POST['equipments'];
    $serializedEquipments = serializeSelectedEquipments($selectedEquipments);

    $department_id = (int)$_SESSION['department_id'];

    // Validate user input and check for request errors.
    $error = approvalValidate($pdo, $department_id , $event_name, $organization, $description, $venue_name, $event_started, $event_ended);

    if ($error > 0) {
        // Redirect to the request page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../../department/request.php');
    } else {
        try {
            // Attempt to create a request if validation passes.
            $success = createDepartmentRequest($pdo, $department_id, $event_name, $organization, $description, $event_type, $venue_name, $event_started, $event_ended, $serializedEquipments);

            if ($success === true) {
                // Redirect to the login page after successful registration.
                redirectWithMessage('data_success', 'Request Sent!', '../../../../../department/request.php');
            }
        } catch(Exception $e) {
            // throw and error message if the request fails.
            throw new Exception('Department user request failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}