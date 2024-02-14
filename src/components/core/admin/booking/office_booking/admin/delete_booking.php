<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/admin_session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/booking.php';

// Admin delete for office booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $event_name = getEventName($pdo, $id);

    $success = deleteOfficeBooking($pdo, $id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Office booking event name: "'. $event_name .'" has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);
        
        redirectWithMessage('data_success', 'Office booking deleted successfully!', '../../../../../../admin/office-cancelled-events.php');
    } else {
        redirectWithMessage('data_error', 'Office booking delete failed', '../../../../../../admin/office-cancelled-events.php');
    }
}

// Close the database connection.
$pdo = null;