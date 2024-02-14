<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/office_validate.php';
require_once __DIR__ . '/office.php';

// Approving request handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $office_id = (int)$_POST['reject-id'];
    $message = $_POST['message'];
    $email = getOfficeEmail($pdo, $office_id);
    $user = getOfficeName($pdo, $office_id);

    $success = rejectOfficeAccountRequest($pdo, $office_id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Office account request from '. $user .' has been rejected by '. $_SESSION['username'] .'. Reason: '. $message;
        insertHistory($pdo, $role, $message);

        include '../../mail/notify_officeAccRequestRejected.php';
        redirectWithMessage('data_success', 'Office Account Request rejected! ', '../../../../admin/account-requests.php');
    } else {
        redirectWithMessage('data_error', 'Reject Acount request error.', '../../../../admin/account-requests.php');
    }
}

// Close the database connection.
$pdo = null;