<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/eventTypes.php';

// Delete event type handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['delete_id'];

    $success = deleteEventType($pdo, $id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Event type ID '. $id .' has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Event type ID ' . $id . ' deleted successfully!', '../../../../admin/eventTypes.php');
    } else {
        redirectWithMessage('data_error', 'Event type ID ' . $id . ' delete failed.', '../../../../admin/eventTypes.php');
    }
}

// Close the database connection.
$pdo = null;