<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/admin_session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/booking.php';

// Admin delete for department booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $event_name = getEventName($pdo, $id);

    $success = deleteSchoolEvent($pdo, $id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'School event name: "'. $event_name .'" has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);
        
        redirectWithMessage('data_success', 'School Event Id number '. $id .' deleted successfully!', '../../../../../../admin/school_events.php');
    } else {
        redirectWithMessage('data_error', 'School Event Id number '. $id .' delete failed', '../../../../../../admin/school_events.php');
    }
}

// Close the database connection.
$pdo = null;