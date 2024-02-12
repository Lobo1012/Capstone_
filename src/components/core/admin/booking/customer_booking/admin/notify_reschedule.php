<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/admin_session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/booking.php';

// Admin cancel for Customer booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $customer_id = (int)$_POST['customer_id'];
    // $reason = $_POST['message'];
    $event_name = getEventName($pdo, $id);
    $original_date = getFormattedDateAndTimeRange($pdo, $id);
    $email = getCustomerEmail($pdo, $customer_id);
    $contact = getCustomerContact($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);
    // $type = 'scheduled';

    // Email
    include '../../../../mail/sendNotice.php';
    // sms
    include '../../../../../api/reschedule.php';
        // History
        
        redirectWithMessage('data_success', 'Customer "'. $user .'" has been notified successfully!', '../../../../../../admin/customer-scheduled-bookings.php');
    } else {
        redirectWithMessage('data_error', 'Customer sent notification failed', '../../../../../../admin/customer-scheduled-bookings.php');
}


// Close the database connection.
$pdo = null;