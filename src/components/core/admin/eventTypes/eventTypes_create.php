<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/eventTypes_validate.php';
require_once __DIR__ . '/eventTypes.php';

// Create event type handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_type = $_POST['eventType'];

    $error = eventTypeCreateValidator($pdo, $event_type);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/eventTypes.php');
    } else {
        $success = createEventType($pdo, $event_type);
            
        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Event type '. $event_type .' has been created by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'New event type created successfully!', '../../../../admin/eventTypes.php');
        } else {
            redirectWithMessage('data_error', 'Create event type failed.', '../../../../admin/eventTypes.php');
        }
    }
}

// Close the database connection.
$pdo = null;