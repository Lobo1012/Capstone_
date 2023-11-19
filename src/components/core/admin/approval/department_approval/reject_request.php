<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/approval.php';

// Approving request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reject_id = (int)$_POST['reject_id'];
    $approver_id = (int)$_SESSION['approver_id'];
    $department_id = (int)$_POST['department_id'];
    $message = $_POST['message'];
    $email = getDepartmentEmail($pdo, $department_id);
    $user = getDepartmentName($pdo, $department_id);

    try {
        // Attempt to approve a request.
        $success = rejectDepartmentRequest($pdo, $reject_id, $approver_id);

        if ($success === true) {
            include '../../../mail/send_reject-msg.php';

            // Insert notification into the database
            $notification_type = "Your Request has been Rejected!";
            $notification_message = "Reason:" . ' ' . $message;
            insertNotification($pdo, $department_id, $notification_type, $notification_message);

            // Redirect back to the request approval page if approving success.;
            redirectWithMessage('data_success', 'Department user ID ' . $reject_id . ' request rejected! ', '../../../../../approver/department_requests.php');
        }else{
            redirectWithMessage('data_error', 'Request reject error.', '../../../../../approver/department_requests.php');
        }
    } catch(Exception $e) {
        // throw and error message if approving request fails.
        throw new Exception('Approving request failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}