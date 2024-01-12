<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/admin_session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/booking.php';

// Admin delete for Customer booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $event_name = getEventName($pdo, $id);

    $success = deleteCustomerBooking($pdo, $id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Customer booking event name: "'. $event_name .'" has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);
        
        redirectWithMessage('data_success', 'Customer booking id number: "'. $id .'" deleted successfully!', '../../../../../../admin/customer-cancelled-bookings.php');
    } else {
        redirectWithMessage('data_error', 'Customer booking delete failed', '../../../../../../admin/customer-cancelled-bookings.php');
    }
}

// Close the database connection.
$pdo = null;