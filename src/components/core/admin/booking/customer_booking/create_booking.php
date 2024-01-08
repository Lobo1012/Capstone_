<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

// Customer payment menthod handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = (int)$_SESSION['customer_id'];
    $booking_id = getBookingId($pdo);
    $organization = $_POST['organization'];
    $venue_name = $_POST['venue_name'];
    $event_name = $_POST['event_name'];
    $event_type = $_POST['event_type'];
    $description = $_POST['description'];
    $date_start = $_POST['date_started'];
    $date_end = $_POST['date_ended'];
    $total_days = $_POST['total_days'];
    $time_start = $_POST['start_time'];
    $time_end = $_POST['end_time'];
    // Convert date to Y-m-d format
    $date_started = (new DateTime($date_start))->format('Y-m-d');
    $date_ended = (new DateTime($date_end))->format('Y-m-d');
    // Convert time to H:i:s format
    $start_time = (new DateTime($time_start))->format('H:i:s');
    $end_time = (new DateTime($time_end))->format('H:i:s');
    $duration_hour = $_POST['duration_hour'];
    $headcount = $_POST['number_of_attendees'];
    $venue_price = $_POST['venue_price'];
    $total_price = $_POST['total_price'];
    $payment_option = $_POST['payment_option'];
    $role = getRole($pdo, $customer_id);
    $reference_number = generate_reference_number($pdo);
    
    if ($payment_option === 'Paypal') {
        $error = bookingScheduleValidate($pdo, $event_name, $organization, $description, $venue_name, $date_started, $date_ended, $start_time, $end_time);

        if ($error > 0) {
            redirectWithMessage('data_error', strval($error), '../../../../../customer/booking.php');
        } else {
                $success = createBookingSchedule($pdo, $customer_id, $booking_id,  $event_name, $organization, $description, $event_type, $venue_name, $date_started, $date_ended, $start_time, $end_time, $role, $headcount, $total_days, $duration_hour, $venue_price, $total_price, $payment_option, $reference_number);
                
                if ($success === true) {
                    $notification_type = "You've selected Paypal payment.";
                    $notification_message = "You have at least 3 hours to complete this payment. Failure to complete the payment within this timeframe will result in cancellation of your booking.";
                    insertNotification($pdo, $customer_id, $notification_type, $notification_message);
    
                    $user = getCustomerName($pdo, $customer_id);
                    // Insert admin notification into the database
                    $notif_type = "customer booking";
                    $notif_message = $user. ' ' . "Selected Paypal payment for his/her booking.";
                    insertAdminNotification($pdo, $notif_type, $notif_message);
    
                    $notification_type = "customer payment";
                    $notification_message = $user. ' ' . "Selected Paypal payment for his/her booking.";
                    insertCashierNotification($pdo, $notification_type, $notification_message);
    
                    // History
                    $role = 'Customer';
                    $message = 'Customer '. $user .' has selected Paypal payment for their booking.';
                    insertHistory($pdo, $role, $message);
                    
                    redirectWithMessage('data_success', 'You selected Paypal payment. Please pay the exact amount.', "../../../../../customer/paypal_checkout.php?booking_id=$booking_id");
                } else {
                    redirectWithMessage('data_error', 'We were unable to schedule your booking. Please try again later.', '../../../../../customer/home.php');
                }
            }
    } else{
        $error = bookingScheduleValidate($pdo, $event_name, $organization, $description, $venue_name, $date_started, $date_ended, $start_time, $end_time);

        if ($error > 0) {
            redirectWithMessage('data_error', strval($error), '../../../../../customer/home.php');
        } else {
            $success = createBookingSchedule($pdo, $customer_id, $booking_id,  $event_name, $organization, $description, $event_type, $venue_name, $date_started, $date_ended, $start_time, $end_time, $role, $headcount, $total_days, $duration_hour, $venue_price, $total_price, $payment_option, $reference_number);
            
            if ($success === true) {
                $notification_type = "You've selected walk-in payment.";
                $notification_message = "Please proceed to the cashier to finalize your payment for your venue booking. You have at least 3 hours to complete this payment. Failure to complete the payment within this timeframe will result in cancellation of your booking.";
                insertNotification($pdo, $customer_id, $notification_type, $notification_message);

                $user = getCustomerName($pdo, $customer_id);
                // Insert admin notification into the database
                $notif_type = "customer booking";
                $notif_message = $user. ' ' . "Selected walk-in payment for his/her booking.";
                insertAdminNotification($pdo, $notif_type, $notif_message);

                $notification_type = "customer payment";
                $notification_message = $user. ' ' . "Selected walk-in payment for his/her booking.";
                insertCashierNotification($pdo, $notification_type, $notification_message);

                // History
                $role = 'Customer';
                $message = 'Customer '. $user .' has selected walk-in payment for their booking.';
                insertHistory($pdo, $role, $message);
                
                redirectWithMessage('data_success', 'You selected walk-in payment. Please go to the cashier and pay the exact amount.', '../../../../../customer/home.php');
            } else {
                redirectWithMessage('data_error', 'We were unable to schedule your booking. Please try again later.', '../../../../../customer/home.php');
            }
        }
    }
}

// Close the database connection.
$pdo = null;