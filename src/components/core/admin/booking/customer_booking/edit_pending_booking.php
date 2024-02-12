<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/edit_schedule_validate.php';
require_once __DIR__ . '/booking.php';

// Edit pending booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $customer_id = (int)$_SESSION['customer_id'];
    $new_venue = $_POST['new_venue'];
    $venue_name = $new_venue;
    $venue_id = getVenueIdbyName($pdo, $venue_name);
    $date_start = $_POST['date_started'];
    $date_end = $_POST['date_ended'];
    $time_start = $_POST['start_time'];
    $time_end = $_POST['end_time'];
    $total_days = $_POST['total_days'];
    $duration_hour = $_POST['duration_hour'];
    $venue_price = $_POST['venue_price'];
    $total_price = $_POST['total_price'];

    $start_date = (new DateTime($date_start))->format('Y-m-d');
    $end_date = (new DateTime($date_end))->format('Y-m-d');
    $start_time = (new DateTime($time_start))->format('H:i:s');
    $end_time = (new DateTime($time_end))->format('H:i:s');

    $error = bookingScheduleValidate($pdo, $id, $new_venue, $start_date, $end_date, $start_time, $end_time);
    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../../customer/bookings_pending.php');
    } else {
        $success = updateCustomerBooking($pdo, $new_venue, $start_date, $end_date, $start_time, $end_time, $id, $total_days, $duration_hour, $venue_price, $total_price);

        if ($success === true) {
            $booking_id = $id;
            $user = getCustomerName($pdo, $customer_id);
            $event_name = getEventName($pdo, $booking_id);
            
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