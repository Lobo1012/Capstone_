<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/booking.php';

// Cancel Office booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST["id"];
    $office_id = (int)$_SESSION['office_id'];

    $success = cancelOfficeBooking($pdo, $booking_id);
            
    if ($success === true) {
        $notification_type = "Booking Cancelled";
        $notification_message = "Your booking id number, ".$booking_id." has been cancelled.";
        insertNotification($pdo, $office_id, $notification_type, $notification_message);

        $user = getOfficeName($pdo, $office_id);
        // Insert admin notification into the database
        $notif_type = "Office booking";
        $notif_message = $user. ' ' . "booking id number, ".$booking_id." has been cancelled.";
        insertAdminNotification($pdo, $notif_type, $notif_message);

        $notification_type = "Office payment";
        $notification_message = $user. ' ' . "booking id number, ".$booking_id." has been cancelled.";
        insertCashierNotification($pdo, $notification_type, $notification_message);

        // History
        $role = 'Office';
        $message = 'Office '. $user . ' '." cancelled his/her booking with id number, ".$booking_id.".";
        insertHistory($pdo, $role, $message);
        
        redirectWithMessage('data_success', "Your booking id number, ".$booking_id." has been cancelled successfully.", '../../../../../office/bookings.php');
    } else {
        redirectWithMessage('data_error', 'Payment Error. Please try again later.', '../../../../../office/bookings.php');
    }
}

// Close the database connection.
$pdo = null;