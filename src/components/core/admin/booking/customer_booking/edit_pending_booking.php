<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

// Edit pending booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $new_venue = $_POST['new_venue'];
    $date_started = $_POST['date_started'];
    $date_ended = $_POST['date_ended'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    $error = editPendingBookingValidator($pdo, $new_venue, $date_started, $date_ended, $start_time, $end_time);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../../customer/bookings_pending.php');
    } else {
        $success = updatePendingBooking($pdo, $new_venue, $date_started, $date_ended, $start_time, $end_time, $id);

        if ($success === true) {
            $customer_id = $id;
            $user = getCustomerName($pdo, $customer_id);
            $event_name = getEventName($pdo, $customer_id);
            
            // Customer notification.
            $notification_type = "Pending booking";
            $notification_message = "You have successfully updated your pending booking.";
            insertNotification($pdo, $customer_id, $notification_type, $notification_message);

            // Cashier notification.
            $notification_type = 'Customer pending booking';
            $notification_message = $user. ' ' . 'has update his/her booking. Event name: '. $event_name .'.';
            insertCashierNotification($pdo, $notification_type, $notification_message);

            // History
            $role = 'Customer';
            $message = $user. ' ' . 'has update his/her booking. Event name: '. $event_name .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'You successfully updated your pending booking.', '../../../../../customer/bookings_pending.php');
        } else {
            redirectWithMessage('data_error', 'Pending booking update Failed. .', '../../../../../customer/bookings_pending.php');
        }
    }
}

// Close the database connection.
$pdo = null;