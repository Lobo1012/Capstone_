<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $unverify_id = (int)$_POST['unverify_id'];
    $customer_id = (int)$_POST['customer_id'];
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);
    $reason = $_POST['reason']; // Access the selected radio button value
    $message = ""; // Initialize the message variable

    // Check if "other" reason is selected and assign message accordingly
    if ($reason === "other") {
        $message = $_POST['message']; // Access the message from textarea
    } else {
        // Use the pre-defined message based on the selected radio button
        switch ($reason) {
            case "gcash_not_found":
                $message = "Your Sent via GCash reference number is not found in our GCash transaction history. Please check if the reference number is correct and update it if there is any typo.";
                break;
            // Add other cases for other radio button options
        }
    }

    $success = unverifyGcashPayment($pdo, $unverify_id);

    if ($success === true) {
        // Include mail function if needed
        include '../../../mail/invalidGcashRefNumber-msg.php';

        // Notification
        $notification_type = "GCash Reference Number Invalid.";
        $notification_message = $message;
        insertNotification($pdo, $customer_id, $notification_type, $notification_message);

        // History
        $role = 'Cashier';
        $message = 'Customer '. $user ."'s GGcash payment is marked unverified due to an invalid reference number. Marked by " . $_SESSION['cashier_name'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Customer Booking Payment Status has been mark as Unverified.', '../../../../../cashier/gcash.php');
    } else {
        redirectWithMessage('data_error', 'Unverified Customer Booking error.', '../../../../../cashier/gcash.php');
    }
}

// Close the database connection.
$pdo = null;