<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $schedule_id = (int)$_POST['schedule_id'];
    $customer_id = (int)$_POST['customer_id'];
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);

    $success = scheduleCustomerBooking($pdo, $schedule_id);

    if ($success === true) {
        // include '../../../mail/send_receipt.php';

        // Notification
        $notification_type = "Your Booking has been scheduled!";
        $notification_message = "Please download and print the Contract PDF in 'My Bookings' page.";
        insertNotification($pdo, $customer_id, $notification_type, $notification_message);

        // History
        $role = 'Admin';
        $message = 'Customer booking ID '. $schedule_id .' has been scheduled by ' . $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Customer Booking has been mark as scheduled.', '../../../../../admin/customer_book.php');
    } else {
        redirectWithMessage('data_error', 'Schedule Customer Booking error.', '../../../../../admin/customer_book.php');
    }
}

// Close the database connection.
$pdo = null;