<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Approving request handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $department_id = (int)$_POST['reject-id'];
    $message = $_POST['message'];
    $email = getDepartmentEmail($pdo, $department_id);
    $user = getDepartmentName($pdo, $department_id);

    $success = rejectDepartmentAccountRequest($pdo, $department_id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Department account request from '. $user .' has been rejected by '. $_SESSION['username'] .'. Reason: '. $message;
        insertHistory($pdo, $role, $message);

        include '../../mail/notify_deptAccRequestRejected.php';
        redirectWithMessage('data_success', 'Department Account Request rejected! ', '../../../../admin/account-requests.php');
    } else {
        redirectWithMessage('data_error', 'Reject Acount request error.', '../../../../admin/account-requests.php');
    }
}

// Close the database connection.
$pdo = null;