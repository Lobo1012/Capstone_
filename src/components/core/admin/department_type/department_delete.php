<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/department.php';

// Delete department type handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['delete-id'];

    $success = deleteDepartmentType($pdo, $id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Department ID '. $id .' has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Department ID ' . $id . ' deleted successfully!', '../../../../admin/department.php');
    } else {
        redirectWithMessage('data_error', 'Department ID ' . $id . ' delete failed.', '../../../../admin/department.php');
    }
}

// Close the database connection.
$pdo = null;