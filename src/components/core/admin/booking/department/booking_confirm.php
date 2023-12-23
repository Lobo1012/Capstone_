<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

// Create schedule handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $department_id = (int)$_SESSION['department_id'];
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

    $error = bookingScheduleValidate(
        $pdo,
        $booking_id,
        $event_name,
        $organization,
        $description,
        $venue_name,
        $event_started,
        $event_ended
    );
    
    if ($error > 0) { 
        redirectWithMessage('data_error', strval($error), '../../../../../department/booking.php');
    } else {
        $success = createBookingSchedule(
            $pdo,
            $booking_id,
            $event_name,
            $organization,
            $description,
            $event_type,
            $venue_name,
            $event_started,
            $event_ended,
            $booked_by,
            $role
        );

        if ($success === true) {
            $department = getDepartmentType($pdo, $department_id);
            $user = getDepartmentName($pdo, $department_id);

            // Notification
            $notification_type = "Your Booking has been scheduled!";
            $notification_message = "Please download and print the Contract PDF in 'My Bookings' page.";
            insertNotification($pdo, $department_id, $notification_type, $notification_message);
            
            // Insert admin notification into the database
            $notif_type = "department booking";
            $notif_message = $user. ' ' . 'from'. ' ' .$department. ' ' . "confirmed his/her booking.";
            insertAdminNotification($pdo, $notif_type, $notif_message);
            
            // History
            $role = 'Department';
            $message = 'Department head '. $user .'s booking was confirmed and marked as scheduled.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Your booking is succesfully scheduled. You can wait until it starts.', '../../../../../department/booking.php');
        } else {
            redirectWithMessage('data_error', 'We were unable to schedule your booking. Please try again later or contact us for assistance.', '../../../../../department/booking.php');
        }
    }
}

// Close the database connection.
$pdo = null;