<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete_id = (int)$_POST['delete_id'];

    $success = deleteDepartmentBooking($pdo, $delete_id);

    if ($success === true) {
        // include '../../../mail/send_receipt.php';

        // History
        $role = 'Admin';
        $message = 'Department booking ID '. $delete_id.' has been deleted by ' . $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Department Booking has been deleted successfully.', '../../../../../admin/department_book.php');
    } else {
        redirectWithMessage('data_error', 'Delete Department Booking error.', '../../../../../admin/department_book.php');
    }
}

// Close the database connection.
$pdo = null;