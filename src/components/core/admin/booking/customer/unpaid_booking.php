<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $unpaid_id = (int)$_POST['unpaid_id'];
    $customer_id = (int)$_POST['customer_id'];
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);

    $success = unpaidCustomerBooking($pdo, $unpaid_id);

    if ($success === true) {
        // include '../../../mail/send_receipt.php';
        $notification_type = "Your booking has been unscheduled";
        $notification_message = "We apologize for any inconvenience this may cause. If you have any questions or concerns, please don't hesitate to contact us.";
        insertNotification($pdo, $customer_id, $notification_type, $notification_message);

        redirectWithMessage('data_success', 'Customer Booking has been mark as unpaid.', '../../../../../admin/customer_payments.php');
    } else {
        redirectWithMessage('data_error', 'Unpaid Customer Booking error.', '../../../../../admin/customer_payments.php');
    }
}

// Close the database connection.
$pdo = null;