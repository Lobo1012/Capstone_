<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/eventTypes_validate.php';
require_once __DIR__ . '/eventTypes.php';

// Edit event type handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['eventType_id'];
    $event_type = $_POST['eventType'];
    
    $error = eventTypeEditValidator($pdo, $event_type, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/eventTypes.php');    
    } else {
        $success = updateEventType($pdo, $event_type, $id);

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Event type ID '. $id .' has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Event type ID ' . $id . ' updated successfully!', '../../../../admin/eventTypes.php');
        } else {
            redirectWithMessage('data_error', 'Event type ID ' . $id . ' update failed!', '../../../../admin/eventTypes.php');
        }
    }
}

// Close the database connection.
$pdo = null;