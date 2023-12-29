<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/approval.php';

// Dissapproving request handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete_id = (int)$_POST['delete_id'];
    $admin_id = (int)$_SESSION['admin_id'];
    $customer_id = (int)$_POST['customer_id'];
    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);
    $approver_username = getAdminUsername($pdo,$admin_id);
    $approver = getAdminUsername($pdo,$admin_id). ' (admin)';

    $success = deleteCustomerRequest($pdo, $delete_id);

    if ($success === true) {
        // include '../../../../mail/admin-send_delete-msg.php';

        // Insert notification into the database
        $notification_type = "Your Request has been deleted!";
        $notification_message = "We apologize for any inconvenience this may cause. If you have any questions or concerns, please don't hesitate to contact us.";
        insertNotification($pdo, $customer_id, $notification_type, $notification_message);

        $notif_type = "customer request";
        $notif_message = "A reservation request from".' '. $user . ' '. 'has been deleted by'. ' ' . $approver_username . ', (admin).' ;
        insertAdminNotification($pdo, $notif_type, $notif_message);

        // History
        $role = 'Admin';
        $message = 'Customer booking request from '. $user .' has been deleted by '. $approver_username .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Customer ID ' . $delete_id . ' request deleted!', '../../../../../../admin/customer-approval.php');
    }else{
        redirectWithMessage('data_error', 'delete request failed.', '../../../../../../admin/customer-approval.php');
    }
}

// Close the database connection.
$pdo = null;