<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $processing_id = (int)$_POST['unpaid_id'];
    $customer_id = (int)$_POST['customer_id'];
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);

    $success = undoCustomerBooking($pdo, $processing_id);

    if ($success === true) {
        // include '../../../mail/send_receipt.php';

        // Notification
        $notification_type = "Booking payment status set to Processing";
        $notification_message = "We apologize for any inconvenience this may cause. If you have any questions or concerns, please don't hesitate to contact us.";
        insertNotification($pdo, $customer_id, $notification_type, $notification_message);

        // History
        $role = 'Cashier';
        $message = 'Customer '. $user ."'s booking payment marked as processing by " . $_SESSION['cashier_name'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Customer Booking Payment Status has been mark as processing.', '../../../../../cashier/gcash.php');
    } else {
        redirectWithMessage('data_error', 'Undo Customer Booking error.', '../../../../../cashier/gcash.php');
    }
}

// Close the database connection.
$pdo = null;