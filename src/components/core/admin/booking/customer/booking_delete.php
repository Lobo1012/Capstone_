<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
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
        // History
        // $role = 'Admin';
        // $message = 'Customer booking '. $event_name .' has been store archived.';
        // insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Booking ID "' . $booking_id . '" deleted successfully!', '../../../../admin/booking-list.php');
    } else {
        redirectWithMessage('data_error', 'Booking ID "' . $booking_id . '" failed.', '../../../../admin/booking-list.php');
    }
}

// Close the database connection.
$pdo = null;