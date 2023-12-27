<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/booking_validate.php';
require_once __DIR__ . '/booking.php';

// Create booking form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $approve_token = $_POST['approve_token'];
    $customerRequest = getAllCustomerRequestsByApproveToken($pdo, $approve_token);

    $error = approvalTokenValidate($pdo, $approve_token);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), "../../../../../customer/booking.php");
    } else {
        if (empty($id)) {
            // Iterate over the customer request and create a booking for each one
            foreach ($customerRequest as $customerRequest) {
                $customerRequest_id = (int)$customerRequest['request_id'];
                $customer_id = (int)$customerRequest['customer_id'];
                $totalPaymentFee = (int)$customerRequest['totalPaymentFee'];
                $reference_number = generate_reference_number($pdo);
                $success = createBooking($pdo, $customerRequest_id, $customer_id, $totalPaymentFee, $reference_number);
                
                if ($success === true) {
                    // Delete the approve token column value of the customer request
                    deleteApproveToken($pdo, $customerRequest_id);
                    $user = getCustomerName($pdo, $customer_id);

                    $notification_type = "customer payment";
                    $notification_message = "New booking pending payment from". ' ' .$user. ".";
                    insertCashierNotification($pdo, $notification_type, $notification_message);

                    // Insert admin notification into the database
                    $notif_type = "customer booking";
                    $notif_message = "New booking has been added from". ' ' .$user. ".";
                    insertAdminNotification($pdo, $notif_type, $notif_message);

                    // History
                    $role = 'Customer';
                    $message = 'A new booking has been created by customer '. $user.'.';
                    insertHistory($pdo, $role, $message);
                    
                    // Redirect to the booking page after successful book a schedule.
                    redirectWithMessage('data_success', 'New Booking Added Successfully!', "../../../../../customer/booking.php");
                } else {
                    redirectWithMessage('data_error', 'Booking failed.', "../../../../../customer/booking.php");
                }
            }
        }
    }
}

// Close the database connection.
$pdo = null;