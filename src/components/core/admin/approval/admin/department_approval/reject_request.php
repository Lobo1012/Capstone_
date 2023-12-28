<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/approval.php';

// Approving request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reject_id = (int)$_POST['reject_id'];
    $admin_id = (int)$_SESSION['admin_id'];
    $department_id = (int)$_POST['department_id'];
    $message = $_POST['message'];
    $email = getDepartmentEmail($pdo, $department_id);
    $approver_username = getAdminUsername($pdo,$admin_id);
    $approver = getAdminUsername($pdo,$admin_id). ' (admin)';

    try {
        // Attempt to approve a request.
        $success = rejectDepartmentRequest($pdo, $reject_id, $approver);

        if ($success === true) {
            include '../../../../mail/admin-send_reject-msg.php';

            // Insert customer notification into the database
            $notification_type = "Your Request has been Rejected!";
            $notification_message = "Reason:" . ' ' . $message;
            insertNotification($pdo, $department_id, $notification_type, $notification_message);

            // Insert admin notification into the database
            $notif_type = "department request";
            $notif_message = "A reservation request from".' '. $user . ' '. 'has been rejected by'. ' ' . $approver_username . ', (admin).' ;
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History
            $role = 'Approver';
            $message = 'Department booking request from '. $user .' has been rejected by '. $approver_username .'. Reason: ' . $message;
            insertHistory($pdo, $role, $message);

            // Redirect back to the request approval page if approving success.;
            redirectWithMessage('data_success', 'Department user ID ' . $reject_id . ' request rejected! ', '../../../../../../admin/department-approval.php');
        }else{
            redirectWithMessage('data_error', 'Request reject error.', '../../../../../../admin/department-approval.php');
        }
    } catch(Exception $e) {
        // throw and error message if approving request fails.
        throw new Exception('Approving request failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}