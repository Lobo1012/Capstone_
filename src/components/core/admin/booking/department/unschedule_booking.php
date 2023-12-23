<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $unschedule_id = (int)$_POST['unschedule_id'];
    $department_id = (int)$_POST['department_id'];
    $email = getDepartmentEmail($pdo, $department_id);
    $user = getDepartmentName($pdo, $department_id);

    $success = unscheduleDepartmentBooking($pdo, $unschedule_id);

    if ($success === true) {
        // include '../../../mail/send_receipt.php';

        // Notification
        $notification_type = "Your booking has been unscheduled";
        $notification_message = "We apologize for any inconvenience this may cause. If you have any questions or concerns, please don't hesitate to contact us.";
        insertNotification($pdo, $department_id, $notification_type, $notification_message);

        // History
        $role = 'Admin';
        $message = 'Department booking ID '. $unschedule_id .' has been unscheduled by ' . $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);
        
        redirectWithMessage('data_success', 'Department Booking has been mark as unschedule.', '../../../../../admin/department_book.php');
    } else {
        redirectWithMessage('data_error', 'Unschedule department Booking error.', '../../../../../admin/department_book.php');
    }
}

// Close the database connection.
$pdo = null;