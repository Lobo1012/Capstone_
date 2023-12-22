<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/approver.php';

// Delete approver account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $approver_id = (int)$_POST['delete_id'];

    $success = deleteApprover($pdo, $approver_id);
        
    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Approver account ID '. $approver_id .' has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Approver account ID "' . $approver_id . '" deleted successfully!', '../../../../admin/approver-account.php');
    } else {
        redirectWithMessage('data_error', 'Approver account ID "' . $approver_id . '" delete failed.', '../../../../admin/approver-account.php');
    }
}

// Close the database connection.
$pdo = null;