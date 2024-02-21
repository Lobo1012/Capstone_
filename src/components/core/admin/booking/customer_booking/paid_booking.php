<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = (int)$_POST['paid_id'];
    $customer_id = (int)$_POST['customer_id'];
    $email = getCustomerEmail($pdo, $customer_id);
    $contact = getCustomerContact($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);
    $event_name = getEventName($pdo, $booking_id);

    $customerBooking = getCustomerBookingsById($pdo, $booking_id);
    $payment_method = 'Walk-in';
    $success = paidWalkinBooking($pdo, $booking_id);

    if ($success === true) {
        foreach ($customerBooking as $customerBooking) {

                    $venue_name = $customerBooking['venue_name']; 
                    $date_started = $customerBooking['start_date']; 
                    $date_ended = $customerBooking['end_date']; 
                    $start_time = $customerBooking['start_time']; 
                    $end_time = $customerBooking['end_time'];
                    $reference = $customerBooking['book_ref_number'];
                    $duration = $customerBooking['event_duration'];
                    $venueprice = $customerBooking['venueTotal_fee'];
                    $amount = $customerBooking['totalPaymentFee'];
                    
                    include '../../../mail/send-paid-notification.php';
                    include '../../../../api/paid_notif.php';
                    $cancellBooking = cancelCustomerUnpaidBookings( $pdo, $venue_name, $date_started, $date_ended, $start_time, $end_time, $booking_id);
                    
                    if ($cancellBooking === true) {
                        // Insert notification into the database
                        $notification_type = "Your Booking has been scheduled!";
                        $notification_message = "Your booking id number, ".$booking_id." has been paid successfully through Walk-in payment.";
                        insertNotification($pdo, $customer_id, $notification_type, $notification_message);

                        // History
                        $role = 'Cashier';
                        $message = 'Customer booking ID '. $booking_id .' Walk-in payment has been mark as paid and scheduled by ' . $_SESSION['cashier_name'] .'.';
                        insertHistory($pdo, $role, $message);

                        redirectWithMessage('data_success', 'Customer '. $user .' Booking Payment has been confirmed.', '../../../../../cashier/walk-in.php');
                    } else {
                        redirectWithMessage('data_error', 'Cancellation of ther bookings error.', '../../../../../cashier/walk-in.php');
                    }
                }
    } else {
        redirectWithMessage('data_error', 'Paid Customer Booking error.', '../../../../../cashier/walk-in.php');
    }
}

// Close the database connection.
$pdo = null;