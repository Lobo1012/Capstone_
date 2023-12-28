<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/approval.php';

// Dissapproving request handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reject_id = (int)$_POST['reject_id'];
    $admin_id = (int)$_SESSION['admin_id'];
    $customer_id = (int)$_POST['customer_id'];
    $message = $_POST['message'];
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);
    $approver_username = getAdminUsername($pdo,$admin_id);
    $approver = getAdminUsername($pdo,$admin_id). ' (admin)';

    $success = rejectCustomerRequest($pdo, $reject_id, $approver, $customer_id);

    if ($success === true) {
        include '../../../../mail/admin-send_reject-msg.php';

        // Insert notification into the database
        $notification_type = "Your Request has been Rejected!";
        $notification_message = "Reason:" . ' ' . $message;
        insertNotification($pdo, $customer_id, $notification_type, $notification_message);

        $notif_type = "customer request";
        $notif_message = "A reservation request from".' '. $user . ' '. 'has been rejected by'. ' ' . $approver_username . ', (admin).' ;
        insertAdminNotification($pdo, $notif_type, $notif_message);

        // History
        $role = 'Admin';
        $message = 'Customer booking request from '. $user .' has been rejected by '. $approver_username .'. Reason: ' . $message;
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Customer ID ' . $reject_id . ' request rejected!', '../../../../../../admin/customer-approval.php');
    }else{
        redirectWithMessage('data_error', 'Reject request failed.', '../../../../../../admin/customer-approval.php');
    }
}

// Close the database connection.
$pdo = null;