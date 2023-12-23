<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $unschedule_id = (int)$_POST['unschedule_id'];
    $customer_id = (int)$_POST['customer_id'];
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);

    $success = unscheduleCustomerBooking($pdo, $unschedule_id);

    if ($success === true) {
        // include '../../../mail/send_receipt.php';

        //Notification
        $notification_type = "Your booking has been unscheduled";
        $notification_message = "We apologize for any inconvenience this may cause. If you have any questions or concerns, please don't hesitate to contact us.";
        insertNotification($pdo, $customer_id, $notification_type, $notification_message);

        // History
        $role = 'Admin';
        $message = 'Customer booking ID '. $unschedule_id .' has been unscheduled by ' . $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);
        
        redirectWithMessage('data_success', 'Customer Booking has been mark as unschedule.', '../../../../../admin/customer_book.php');
    } else {
        redirectWithMessage('data_error', 'Unschedule customer Booking error.', '../../../../../admin/customer_book.php');
    }
}

// Close the database connection.
$pdo = null;