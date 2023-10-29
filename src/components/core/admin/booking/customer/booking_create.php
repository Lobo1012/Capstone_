<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/booking_validate.php';
require_once __DIR__ . '/booking.php';

// Create booking form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
        // Get the approval token from the POST request.
    $approve_token = $_POST['approve_token'];
    $customerRequest = getAllCustomerRequestsByApproveToken($pdo, $approve_token);

    // Validate the approval token.
    $error = approvalTokenValidate($pdo, $approve_token);

    if ($error > 0) {
        // Redirect to the booking page with an error message.
        redirectWithMessage('data_error', strval($error), "../../../../../customer/booking.php");
    } else {
        if (empty($id)) {
            
            try {
                // Iterate over the customer request and create a booking for each one
                foreach ($customerRequest as $customerRequest) {
                    $customerRequest_id = (int)$customerRequest['request_id'];
                    $customer_id = (int)$customerRequest['customer_id'];
                    $totalPaymetFee = (int)$customerRequest['venueTotal_fee'];
                
                    // Create a booking for the customer request
                    $success = createBooking($pdo, $customerRequest_id, $customer_id, $totalPaymetFee);
                
                    if ($success === true) {
                        // Delete the approve token column value of the customer request
                        deleteApproveToken($pdo, $customerRequest_id);
                        // Redirect to the booking page after successful book a schedule.
                        redirectWithMessage('data_success', 'Booked Successfully!', "../../../../../customer/booking.php");
                    }
                }
            } catch(Exception $e) {
                // throw and error message if the booking fails.
                throw new Exception('Booking failed. error: ' . $e->getMessage());
            }
        }
    }

    // Close the database connection.
    $pdo = null;
}