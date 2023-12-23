<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

// Create edit booking schedule handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = (int)$_POST['id'];
    $department_id = $_POST['department_id'];
    $request_id = (int)$_POST['request_id'];
    $venue_name = $_POST['edit_venue'];
    $event_started = $_POST['event_started'];
    $event_ended = $_POST['event_ended'];

    $error = scheduleEditValidate(
        $pdo, $booking_id, $venue_name,
        $event_started,
        $event_ended
    );

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../../admin/department_book.php');
    } else {
        $success = editDepartmentBooking(
            $pdo, $booking_id, $request_id,
            $event_started,
            $event_ended
        );

        if ($success === true) {
            $user = getDepartmentName($pdo, $department_id);
            $department = getDepartmentType($pdo, $department_id);
            
            // Notification
            $notification_type = "Your booking schedule has changed.";
            $notification_message = "We apologize for any inconvenience this may cause. Please review your updated schedule details on 'My Bookings' page.";
            insertNotification($pdo, $department_id, $notification_type, $notification_message);

            // History
            $role = 'Admin';
            $message = 'The schedule for department booking ID '. $booking_id .' has been moved by ' . $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Booking ID No.' . $booking_id . ' ' . 'schedule has been updated.', '../../../../../admin/department_book.php');
        } else {
            redirectWithMessage('data_error', 'Booking schedule update Failed. .', '../../../../../admin/department_book.php');
        }
    }
}


// Close the database connection.
$pdo = null;