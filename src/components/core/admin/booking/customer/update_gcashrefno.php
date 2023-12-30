<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $update_id = (int)$_POST['update_id'];
    $customer_id = (int)$_POST['customer_id'];
    $reference_number = $_POST['reference_number'];
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);

    $error = referenceNumberValidate($pdo, $reference_number);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../../customer/transaction.php');
    } else {
        $success = updateGcashReference($pdo, $update_id, $reference_number);

        if ($success === true) {
            // include '../../../mail/send_receipt.php';

            // Notification
            $notification_type = "Gcash Reference Number Updated";
            $notification_message = "Please wait for the confirmation from the cashier. The payment status of you booking will be updated after the cashier's response.";
            insertNotification($pdo, $customer_id, $notification_type, $notification_message);
            
            // Cashier Notification
            $notification_type = "customer payment";
            $notification_message = $user. ' ' . "Updated his/her GCash Reference Number.";
            insertCashierNotification($pdo, $notification_type, $notification_message);

            // History
            $role = 'Customer';
            $message = 'Customer '. $user .' updated his/her GCash reference number.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Your GCash Reference number has been updated successfully.', '../../../../../customer/transaction.php');
        } else {
            redirectWithMessage('data_error', 'Update GCash Reference number error.', '../../../../../customer/transaction.php');
        }
    }
}

// Close the database connection.
$pdo = null;