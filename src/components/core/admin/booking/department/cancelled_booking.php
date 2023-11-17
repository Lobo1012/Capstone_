<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/redirect.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cancelled_id = (int)$_POST['cancelled_id'];
    $department_id = (int)$_POST['department_id'];
    $email = getDepartmentEmail($pdo, $department_id);
    $user = getDepartmentName($pdo, $department_id);

    $success = cancelledDepartmentBooking($pdo, $cancelled_id);

    if ($success === true) {
        // include '../../../mail/send_receipt.php';
        redirectWithMessage('data_success', 'Department Booking has been mark as cancelled.', '../../../../../admin/department_book.php');
    } else {
        redirectWithMessage('data_error', 'Cancel department Booking error.', '../../../../../admin/department_book.php');
    }
}

// Close the database connection.
$pdo = null;