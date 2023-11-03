<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/booking.php';

// Booking delete handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = (int)$_POST['booking-id'];
    $event_name = $_POST['event-name'];
    $event_type = $_POST['event-type'];
    $organization = $_POST['organization'];
    $description = $_POST['description'];
    $venue_name = $_POST['venue-name'];
    $event_started = $_POST['event-started'];
    $event_ended = $_POST['event-ended'];
    $booked_by = $_POST['bookedBy'];
    $role = $_POST['role'];

    try {
        // Attempt to archive the approver account.
        $success = archiveDeletedBooking(
            $pdo,
            $booking_id,
            $event_name,
            $event_type,
            $organization,
            $description,
            $venue_name,
            $event_started,
            $event_ended,
            $booked_by,
            $role
        );

        if ($success === true) {
            redirectWithMessage('data_success', 'Booking ID "' . $booking_id . '" deleted successfully!', '../../../../admin/booking-list.php');
        }
    } catch(Exception $e) {
        // Throw an error message if booking archive fails.
        throw new Exception('Booking archive failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}