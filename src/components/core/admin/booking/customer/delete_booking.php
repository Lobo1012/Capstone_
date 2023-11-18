<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete_id = (int)$_POST['delete_id'];

    $success = deleteCustomerBooking($pdo, $delete_id);

    if ($success === true) {
        // include '../../../mail/send_receipt.php';
        redirectWithMessage('data_success', 'Customer Booking has been deleted successfully.', '../../../../../admin/customer_book.php');
    } else {
        redirectWithMessage('data_error', 'Delete Customer Booking error.', '../../../../../admin/customer_book.php');
    }
}

// Close the database connection.
$pdo = null;