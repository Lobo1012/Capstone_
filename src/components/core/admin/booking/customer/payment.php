<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

// Create schedule handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = (int)$_SESSION['customer_id'];
    $booking_id = (int)$_POST['booking_id'];
    $organization = $_POST['organization'];
    $venue_name = $_POST['venue_name'];
    $event_name = $_POST['event_name'];
    $event_type = $_POST['event_type'];
    $description = $_POST['description'];
    $event_started = $_POST['event_start'];
    $event_ended = $_POST['event_end'];
    $booked_by = $_POST['book_by'];
    $role = $_POST['role'];
    $payment_option = $_POST['payment_option'];
    
    if ($payment_option === 'GCash') {
        redirectWithMessage('data_success', 'GCash Payment.', '../../../../../customer/booking.php');
    }

    $error = bookingScheduleValidate($pdo, $event_name, $organization, $description, $venue_name, $event_started, $event_ended);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../../customer/booking.php');
    } else {
        $success = createBookingSchedule($pdo, $booking_id, $event_name, $organization, $description, $event_type, $venue_name, $event_started, $event_ended, $booked_by, $role, $payment_option );
        
        if ($success === true) {

            $notification_type = "You've confirmed your booking.";
            $notification_message = "Please download the payment slip located on the 'My Bookings' page and proceed to the cashier to pay the exact amount.";
            insertNotification($pdo, $customer_id, $notification_type, $notification_message);

            $user = getCustomerName($pdo, $customer_id);
            // Insert admin notification into the database
            $notif_type = "customer booking";
            $notif_message = $user. ' ' . "Selected walk-in payment for his/her booking.";
            insertAdminNotification($pdo, $notif_type, $notif_message);
            
            redirectWithMessage('data_success', 'Your booking is confirmed. Please download the payment slip and go to the cashier and pay the exact amount.', '../../../../../customer/booking.php');
        }else{
            redirectWithMessage('data_error', 'We were unable to schedule your booking. Please try again later or contact us for assistance.', '../../../../../customer/booking.php');
        }
    }
}

// Close the database connection.
$pdo = null;