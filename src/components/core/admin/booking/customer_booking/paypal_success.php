<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if (isset($_GET["booking_id"])){

    $booking_id = $_GET["booking_id"];
    $customer_id = (int)$_SESSION['customer_id'];
    $customerBooking = getCustomerBookingsById($pdo, $booking_id);
    $event_name = getEventName($pdo, $booking_id);
    $email = getCustomerEmail($pdo, $customer_id);
    $contact = getCustomerContact($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);
    $payment_method = 'Paypal';

    $success = paypalPaymentSuccess($pdo, $booking_id);
            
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
                        $notification_type = "Your Booking has been scheduled!";
                        $notification_message = "Your booking id number, ".$booking_id." has been paid successfully through Paypal.";
                        insertNotification($pdo, $customer_id, $notification_type, $notification_message);
                        // Insert admin notification into the database
                        $notif_type = "customer booking";
                        $notif_message = $user. ' ' . "booking id number, ".$booking_id." has been paid successfully through Paypal.";
                        insertAdminNotification($pdo, $notif_type, $notif_message);

                        $notification_type = "customer payment";
                        $notification_message = $user. ' ' . "booking id number, ".$booking_id." has been paid successfully through Paypal.";
                        insertCashierNotification($pdo, $notification_type, $notification_message);

                        // History
                        $role = 'Customer';
                        $message = 'Customer '. $user . ' '."booking id number, ".$booking_id." has been paid successfully through Paypal.";
                        insertHistory($pdo, $role, $message);
                        
                        redirectWithMessage('data_success', "Your booking id number, ".$booking_id." has been paid successfully through Paypal.", '../../../../../customer/home.php');
                    } else {
                        redirectWithMessage('data_error', 'Cancellation of ther bookings error.', '../../../../../customer/home.php');
                    }
                }
            } else {
                redirectWithMessage('data_error', 'Payment Error. Please try again later.', '../../../../../customer/home.php');
            }

}

// Close the database connection.
$pdo = null;