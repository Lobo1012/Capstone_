<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete_id = (int)$_POST['delete_id'];
    $customer_id = (int)$_POST['customer_id'];
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);

    $success = deleteCustomerBooking($pdo, $delete_id);

    if ($success === true) {
        // include '../../../mail/send_receipt.php';

        // Notification
        $notification_type = "Your Booking has been deleted";
        $notification_message = "We apologize for any inconvenience this may cause. If you have any questions or concerns, please don't hesitate to contact us.";
        insertNotification($pdo, $customer_id, $notification_type, $notification_message);

        // History
        $role = 'Admin';
        $message = 'Customer booking ID '. $delete_id.' has been deleted by ' . $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Customer Booking has been deleted successfully.', '../../../../../admin/customer_book.php');
    } else {
        redirectWithMessage('data_error', 'Delete Customer Booking error.', '../../../../../admin/customer_book.php');
    }
}

// Close the database connection.
$pdo = null;