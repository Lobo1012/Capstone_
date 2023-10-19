<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/booking_validate.php';
require_once __DIR__ . '/booking.php';

// Create booking form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $event_name = $_POST['event'];
    $organization = $_POST['organization'];
    $description = $_POST['description'];
    $venue_name = $_POST['venue'];
    $event_started = $_POST['event_started'];
    $event_ended = $_POST['event_ended'];

    // Validate user input and check for request errors.
    $error = bookingValidate($event_name, $organization, $description, $venue_name, $event_started, $event_ended);

    if ($error > 0) {
        // Redirect to the booking page with an error message.
        redirectWithMessage('data_error', strval($error), "../../../../customer/booking.php");
    } else {
        if (empty($id)) {
            try {
                // Attempt to book a schedule if validation passes.
                $success = createBooking($pdo, $event_name, $organization, $description, $venue_name, $event_started, $event_ended);

                if ($success === true) {
                    // Redirect to the booking page after successful book a schedule.
                    redirectWithMessage('data_success', 'Booked Successfully!', "../../../../customer/booking.php");
                }
            } catch(Exception $e) {
                // throw and error message if the booking fails.
                throw new Exception('Booking Failed. Error: ' . $e->getMessage());
            }
        }
    }

    // Close the database connection.
    $pdo = null;
}