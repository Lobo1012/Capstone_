<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/office.php';

// Delete office account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $office_id = (int)$_POST['delete-id'];

    $success = deleteOfficeUser($pdo, $office_id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'office account ID '. $office_id .' has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Office account ID "' . $office_id . '" deleted successfully!', '../../../../admin/office-account.php');
    } else {
        redirectWithMessage('data_error', 'Office account ID "' . $office_id . '" delete failed.', '../../../../admin/office-account.php');
    }
}

// Close the database connection.
$pdo = null;