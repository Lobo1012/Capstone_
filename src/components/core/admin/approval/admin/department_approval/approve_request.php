<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/approval.php';

// Approving department request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $approve_id = (int)$_POST['approve_id'];
    $department_id = (int)$_POST['department_id'];
    $admin_id = (int)$_SESSION['admin_id'];
    $approval_token = bin2hex(random_bytes(8));
    $email = getDepartmentEmail($pdo, $department_id);
    $user = getDepartmentName($pdo, $department_id);
    $venue_name = getDepartmentVenueName($pdo, $approve_id);
    $event_sarted = getDepartmentEventStarted($pdo, $approve_id);
    $event_ended = getDepartmentEventEnded($pdo, $approve_id);
    $approver_username = getAdminUsername($pdo,$admin_id);
    $approver = getAdminUsername($pdo,$admin_id). ' (admin)';

    $success = approveDepartmentRequest($pdo, $approve_id, $approver, $approval_token);

    if ($success === true) {
        // Create the function here to reject all equal and below datetime of the starting datetime of the approved request, with the same venue.
        rejectConflictingRequests($pdo, $venue_name, $event_sarted, $event_ended, $approve_id);
        
        include '../../../../mail/admin-send_approve_token.php';

        // Insert notification into the database
        $notification_type = "Your Request has been Approved!";
        $notification_message = "Please check your email for your booking approval token. Then, go to the 'My Bookings' section and click the 'Book' button. Enter your approval token to create a new booking.";
        insertNotification($pdo, $department_id, $notification_type, $notification_message);

        $notif_type = "department request";
        $notif_message = "A reservation request from".' '. $user . ' '. 'has been approved by'. ' ' . $approver_username . ', (admin).' ;
        insertAdminNotification($pdo, $notif_type, $notif_message);

        // History
        $role = 'Admin';
        $message = 'Department booking request from '. $user .' has been approved by '. $approver_username . '.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Department request approved! Approval token has been sent to Department user ID ' . $approve_id . '.', '../../../../../../admin/department-approval.php');
    } else {
        redirectWithMessage('data_error', 'Request approve error.', '../../../../../../admin/department-approval.php');
    }
}

// Close the database connection.
$pdo = null;