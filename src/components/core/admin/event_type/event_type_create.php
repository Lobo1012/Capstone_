<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/event_type_validate.php';
require_once __DIR__ . '/event_type.php';

// Register equipment form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventType = $_POST['eventType'];

    // Validate equipment input and check for venue creation errors.
    $error = eventTypeCreateValidate($pdo, $eventType);

    if ($error > 0) {
        // Redirect to the equipment creation page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/event-types.php');
    } else {
        try {
            // Attempt to add the equipment if validation passes.
            $success = createEventTypeName($pdo, $eventType);
            
            if ($success === true) {
                // Redirect to the manage equipment page after successful equipment creation.
                redirectWithMessage('data_success', 'New Equipment named "'.$eventType.'" has been created successfully.', '../../../../admin/event-types.php');
            }
        } catch(Exception $e) {
            // throw and error message if equipment creation fails.
            throw new Exception('Create Equipment Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}