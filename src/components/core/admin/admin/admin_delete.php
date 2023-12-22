<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/admin_validate.php';
require_once __DIR__ . '/admin.php';

// Delete admin account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = (int)$_POST['delete-id'];

    $error = isMasterAdmin($pdo, $admin_id);

    if ($error === true) {
        redirectWithMessage('data_error', 'Master Admin ID "' . $admin_id . '" cannot be deleted.', '../../../../admin/admin-account.php');
    } else {
        $success = deleteAdmin($pdo, $admin_id);
    
        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Admin account ID '. $admin_id .' has been deleted by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Admin account ID "' . $admin_id . '" deleted successfully!', '../../../../admin/admin-account.php');
        } else {
            redirectWithMessage('data_error', 'Admin account ID "' . $admin_id . '" delete failed.', '../../../../admin/admin-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;