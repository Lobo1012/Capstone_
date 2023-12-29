<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/approval.php';

// Approving request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete_id = (int)$_POST['delete_id'];
    $admin_id = (int)$_SESSION['admin_id'];
    $department_id = (int)$_POST['department_id'];
    $email = getDepartmentEmail($pdo, $department_id);
    $approver_username = getAdminUsername($pdo,$admin_id);
    $approver = getAdminUsername($pdo,$admin_id). ' (admin)';

    try {
        // Attempt to approve a request.
        $success = deleteDepartmentRequest($pdo, $delete_id);

        if ($success === true) {
            // include '../../../../mail/admin-send_delete-msg.php';

            // Insert customer notification into the database
            $notification_type = "Your Request has been deleteed!";
            $notification_message = "We apologize for any inconvenience this may cause. If you have any questions or concerns, please don't hesitate to contact us.";
            insertNotification($pdo, $department_id, $notification_type, $notification_message);

            // Insert admin notification into the database
            $notif_type = "department request";
            $notif_message = "A reservation request from".' '. $user . ' '. 'has been deleted by'. ' ' . $approver_username . ', (admin).' ;
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History
            $role = 'Approver';
            $message = 'Department booking request from '. $user .' has been deleteed by '. $approver_username .'.';
            insertHistory($pdo, $role, $message);

            // Redirect back to the request approval page if Deleting success.;
            redirectWithMessage('data_success', 'Department user ID ' . $delete_id . ' request deleted! ', '../../../../../../admin/department-approval.php');
        }else{
            redirectWithMessage('data_error', 'Request delete error.', '../../../../../../admin/department-approval.php');
        }
    } catch(Exception $e) {
        // throw and error message if Deleting request fails.
        throw new Exception('Deleting request failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}