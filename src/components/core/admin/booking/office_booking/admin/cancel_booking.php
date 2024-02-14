<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/admin_session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/booking.php';

// Admin cancel for office booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $reason = $_POST['reason'];
    $event_name = getEventName($pdo, $id);

    $success = cancelOfficeBooking($pdo, $id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Office booking event name: "'. $event_name .'" has been cancelled by '. $_SESSION['username'] .'. Reason: '. $reason .'.';
        insertHistory($pdo, $role, $message);
        
        redirectWithMessage('data_success', 'Office booking cancelled successfully!', '../../../../../../admin/office_book.php');
    } else {
        redirectWithMessage('data_error', 'Office booking update failed', '../../../../../../admin/office_book.php');
    }
}

// Close the database connection.
$pdo = null;