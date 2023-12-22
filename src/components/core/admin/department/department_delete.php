<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/department.php';

// Delete department account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dept_id = (int)$_POST['delete-id'];

    $success = deleteDepartmentUser($pdo, $dept_id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Department account ID '. $dept_id .' has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Department account ID "' . $dept_id . '" deleted successfully!', '../../../../admin/department-account.php');
    } else {
        redirectWithMessage('data_error', 'Department account ID "' . $dept_id . '" delete failed.', '../../../../admin/department-account.php');
    }
}

// Close the database connection.
$pdo = null;