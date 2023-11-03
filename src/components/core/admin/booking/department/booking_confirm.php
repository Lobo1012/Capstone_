<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

// Create schedule handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = (int)$_POST['booking_id'];
    $organization = $_POST['organization'];
    $venue_name = $_POST['venue_name'];
    $event_name = $_POST['event_name'];
    $event_type = $_POST['eventType'];
    $description = $_POST['description'];
    $event_started = $_POST['event_start'];
    $event_ended = $_POST['event_end'];
    $booked_by = $_POST['book_by'];
    $role = $_POST['role'];
    

    // Validate booking errors.
    $error = bookingScheduleValidate($pdo, $booking_id , $event_name, $organization, $description, $venue_name, $event_started, $event_ended);


    if ($error > 0) {
        // Redirect to the booking page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../../department/booking.php');
    } else {
        try {
            // Attempt to create a schedule if validation passes.
            $success = createBookingSchedule($pdo, $booking_id, $event_name, $organization, $description, $event_type, $venue_name, $event_started, $event_ended, $booked_by, $role );

            if ($success === true) {
                redirectWithMessage('data_success', 'Your booking is succesfully scheduled. You can wait until it starts.', '../../../../../department/booking.php');
            }else{
                redirectWithMessage('data_error', 'We were unable to schedule your booking. Please try again later or contact us for assistance.', '../../../../../department/booking.php');
            }
        } catch(Exception $e) {
            // throw and error message if the request fails.
            throw new Exception('Department user request failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}