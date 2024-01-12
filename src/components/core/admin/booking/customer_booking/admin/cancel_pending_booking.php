<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/admin_session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/booking.php';

// Admin cancel for Customer booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $customer_id = (int)$_POST['customer_id'];
    $reason = $_POST['message'];
    $event_name = getEventName($pdo, $id);

    $type = 'pending';
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);

    $success = cancelCustomerPendingBooking($pdo, $id);

    if ($success === true) {

        include '../../../../mail/sendScheduleCancelationNotice.php';

        // History
        $role = 'Admin';
        $message = 'Customer booking event name: "'. $event_name .'" has been cancelled by '. $_SESSION['username'] .'. Reason: '. $reason .'.';
        insertHistory($pdo, $role, $message);
        
        redirectWithMessage('data_success', 'Customer booking id number "'. $id .'" cancelled successfully!', '../../../../../../admin/customer-pending-bookings.php');
    } else {
        redirectWithMessage('data_error', 'Customer booking id number "'. $id .'" cancell failed', '../../../../../../admin/customer-pending-bookings.php');
    }
}

// Close the database connection.
$pdo = null;