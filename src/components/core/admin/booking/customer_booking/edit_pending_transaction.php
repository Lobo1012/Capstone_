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
    $selected_payment = $_POST['payment_option'];
    $customer_id = (int)$_SESSION['customer_id'];

    if (empty($selected_payment)) {
        redirectWithMessage('data_error', 'Payment method cannot be empty.', '../../../../../customer/transaction_pending.php');
    } else {
        $success = updatePaymentMethod($pdo, $selected_payment, $id);

        if ($success === true) {
            $booking_id = $id;
            $user = getCustomerName($pdo, $customer_id);
            $event_name = getEventName($pdo, $booking_id);
            
            // Customer notification.
            $notification_type = "Pending booking transaction";
            $notification_message = "You have successfully updated the payment method for your pending booking.";
            insertNotification($pdo, $customer_id, $notification_type, $notification_message);

            // Cashier notification.
            $notification_type = 'Customer pending booking';
            $notification_message = $user. ' ' . 'has update his/her booking payment method. Event name: '. $event_name .'.';
            insertCashierNotification($pdo, $notification_type, $notification_message);

            // History
            $role = 'Customer';
            $message = $user. ' ' . 'has update his/her booking payment method. Event name: '. $event_name .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', "Your booking id number, ".$id." payment method has been changed into ".$selected_payment.".", '../../../../../customer/transaction_pending.php');
        } else {
            redirectWithMessage('data_error', 'Payment method update update Failed. .', '../../../../../customer/transaction_pending.php');
        }
    }
}

// Close the database connection.
$pdo = null;