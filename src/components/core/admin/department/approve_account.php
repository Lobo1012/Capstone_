<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Approving request handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $department_id = (int)$_POST['approve-id'];
    $email = getDepartmentEmail($pdo, $department_id);
    $user = getDepartmentName($pdo, $department_id);

    $success = approveDepartmentAccountRequest($pdo, $department_id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Department account request from '. $user .' has been approved by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        include '../../mail/notify_deptAccRequestApproved.php';
        redirectWithMessage('data_success', 'Department Account Request approved! ', '../../../../admin/account-requests.php');
    } else {
        redirectWithMessage('data_error', 'Approve Acount request error.', '../../../../admin/account-requests.php');
    }
}

// Close the database connection.
$pdo = null;