<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/booking_validate.php';
require_once __DIR__ . '/booking.php';

// Create booking form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
        // Get the approval token from the POST request.
    $approve_token = $_POST['approve_token'];

    // Validate the approval token.
    $error = approvalTokenValidate($pdo, $approve_token);

    if ($error > 0) {
        // Redirect to the booking page with an error message.
        redirectWithMessage('data_error', strval($error), "../../../../customer/booking.php");
    } else {
        if (empty($id)) {
            // The approval token is valid.
            $customerRequest_id = (int)getCustomerRequestsID($pdo,$approve_token);
            $customer_id = (int)getCustomerID($pdo,$approve_token);
            $totalPaymetFee = (int)getVenueTotal_fee($pdo,$approve_token);
            try {

                // Attempt to book a schedule if validation passes.
                $success = createBooking($pdo, $customerRequest_id, $customer_id, $totalPaymetFee);

                if ($success === true) {
                    // Redirect to the booking page after successful book a schedule.
                    redirectWithMessage('data_success', 'Booked Successfully!', "../../../../customer/booking.php");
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