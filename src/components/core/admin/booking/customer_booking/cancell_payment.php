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

    $success = paypalPaymentCancelled($pdo, $booking_id);
            
            if ($success === true) {
                $notification_type = "Payment Cancelled";
                $notification_message = "Your booking id number, ".$booking_id." has been cancelled. This is due to your cancellation of paypal payment.";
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
                
                redirectWithMessage('data_success', "Your booking id number, ".$booking_id." payment has been cancelled successfully.", '../../../../../customer/home.php');
            } else {
                redirectWithMessage('data_error', 'Payment Error. Please try again later.', '../../../../../customer/home.php');
            }

}

// Close the database connection.
$pdo = null;