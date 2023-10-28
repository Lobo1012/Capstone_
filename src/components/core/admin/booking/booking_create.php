<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/booking_validate.php';
require_once __DIR__ . '/booking.php';

// Create booking form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get the approval token from the POST request.
    $approve_token = $_POST['approve_token'];

    // Validate the approval token.
    $error = approvalTokenValidate($pdo, $approve_token);

    if ($error > 0) {
        // Redirect to the booking page with an error message.
        redirectWithMessage('data_error', strval($error), "../../../../customer/booking.php");
    } else {
        if (empty($approve_token)) {
            // The approval token is valid.
            // Select all columns from the customer_requests table where approval_id is equal to the given approve_token.
            $pdoStatement = selectCustomerRequestsByApprovalToken($pdo, $approve_token);

            // Fetch the customer request data from the PDOStatement object.
            $customerRequest = $pdoStatement->fetch(PDO::FETCH_ASSOC);

            // Put all of the column values in variables.
            $event_name = $customerRequest['event_name'];
            $organization = $customerRequest['organization'];
            $description = $customerRequest['description'];
            try {
                // Attempt to book a schedule if validation passes.
                $success = createBooking($pdo, $event_name, $organization, $description, $venue_name, $event_started, $event_ended);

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