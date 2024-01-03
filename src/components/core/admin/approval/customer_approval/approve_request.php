<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/approval.php';

// Approving request handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $approve_id = (int)$_POST['approve_id'];
    $customer_id = (int)$_POST['customer_id'];
    $approver_id = (int)$_SESSION['approver_id'];
    $approval_token = bin2hex(random_bytes(8));
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);
    $venue_name = getCustomerVenueName($pdo, $approve_id);
    $event_sarted = getCustomerEventStarted($pdo, $approve_id);
    $event_ended = getCustomerEventEnded($pdo, $approve_id);
    $approver = getApproverName($pdo,$approver_id);

    $success = approveCustomerRequest($pdo, $approve_id, $approver, $approval_token);

    if ($success === true) {
        // Create the function here to reject all equal and below datetime of the starting datetime of the approved request, with the same venue.
        rejectConflictingRequests($pdo, $venue_name, $event_sarted, $event_ended, $approve_id);
        
        include '../../../mail/send_approve-token.php';

        // Insert notification into the database
        $notification_type = "Your Request has been Approved!";
        $notification_message = "Please check your email for your booking approval token. Then, go to the 'My Bookings' section and click the 'Book' button. Enter your approval token to create a new booking.";
        insertNotification($pdo, $customer_id, $notification_type, $notification_message);

        $notif_type = "customer request";
        $notif_message = "A reservation request from".' '. $user . ' '. 'has been approved by'. ' ' . $approver . '.' ;
        insertAdminNotification($pdo, $notif_type, $notif_message);

        // History
        $role = 'Approver';
        $message = 'Customer booking request from '. $user .' has been approved by '. $approver .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Customer request approved! Approval token has been sent to Customer ID ' . $approve_id . '.', '../../../../../approver/customer_requests.php');
    } else {
        redirectWithMessage('data_error', 'Approve request error.', '../../../../../approver/customer_requests.php');
    }
}

// Close the database connection.
$pdo = null;