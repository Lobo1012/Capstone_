<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $failed_id = (int)$_POST['failed_id'];
    $customer_id = (int)$_POST['customer_id'];
    $admin_id = (int)$_SESSION['admin_id'];
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);
    $admin_username = getAdminUsername($pdo,$admin_id);
    $reason = $_POST['reason2']; // Access the selected radio button value
    $message = ""; // Initialize the message variable

    // Check if "other" reason is selected and assign message accordingly
    if ($reason === "other2") {
        $message = $_POST['message2']; // Access the message from textarea
    } else {
        // Use the pre-defined message based on the selected radio button
        switch ($reason) {
            case "gcashPaymentFailed":
                $message = "There is no valid proff that you pay via GCash and your entered reference number is not valid.";
                break;
            // Add other cases for other radio button options
        }
    }

    $success = failedGcashPayment($pdo, $failed_id);

    if ($success === true) {
        // Include mail function if needed

        // Notification
        $notification_type = "GCash Payment Failed.";
        $notification_message = $message;
        insertNotification($pdo, $customer_id, $notification_type, $notification_message);

        // History
        $role = 'Admin';
        $message = 'Customer '. $user ."'s GCash payment status has been mark as failed by". ' ' . $admin_username . '.' ;
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Customer Booking Payment Status has been mark as Unverified.', '../../../../../admin/gcash.php');
    } else {
        redirectWithMessage('data_error', 'Unverified Customer Booking error.', '../../../../../admin/gcash.php');
    }
}

// Close the database connection.
$pdo = null;

