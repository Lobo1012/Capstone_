<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
// require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paid_id = (int)$_POST['paid_id'];
    $customer_id = (int)$_POST['customer_id'];
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);

    $success = paidCustomerBooking($pdo, $paid_id);

    if ($success === true) {
        // include '../../../mail/send_receipt.php';
        redirectWithMessage('data_success', 'Customer Booking has been mark as paid.', '../../../../../admin/customer_book.php');
    } else {
        redirectWithMessage('data_error', 'Paid Customer Booking error.', '../../../../../admin/customer_book.php');
    }
}

// Close the database connection.
$pdo = null;