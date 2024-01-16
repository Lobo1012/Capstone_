<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $booking_id = $_POST["cancell_id"];
    $customer_id = (int)$_SESSION['customer_id'];

    $success = paypalPaymentCancelled($pdo, $booking_id);
            
            if ($success === true) {
                $notification_type = "Booking Cancelled";
                $notification_message = "Your booking id number, ".$booking_id." has been cancelled by you.";
                insertNotification($pdo, $customer_id, $notification_type, $notification_message);

                $user = getCustomerName($pdo, $customer_id);
                // Insert admin notification into the database
                $notif_type = "customer booking";
                $notif_message = $user. ' ' . "booking id number, ".$booking_id." has been cancelled.";
                insertAdminNotification($pdo, $notif_type, $notif_message);

                $notification_type = "customer payment";
                $notification_message = $user. ' ' . "booking id number, ".$booking_id." has been cancelled.";
                insertCashierNotification($pdo, $notification_type, $notification_message);

                // History
                $role = 'Customer';
                $message = 'Customer '. $user . ' '." cancelled his/her booking with id number, ".$booking_id.".";
                insertHistory($pdo, $role, $message);
                
                redirectWithMessage('data_success', "Your booking id number, ".$booking_id." has been cancelled successfully.", '../../../../../customer/bookings_pending.php');
            } else {
                redirectWithMessage('data_error', 'Payment Error. Please try again later.', '../../../../../customer/bookings_pending.php');
            }

}

// Close the database connection.
$pdo = null;