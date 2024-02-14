<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/office.php';

// Delete office type handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['delete-id'];

    $success = deleteOfficeType($pdo, $id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Office ID '. $id .' has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Office ID ' . $id . ' deleted successfully!', '../../../../admin/office.php');
    } else {
        redirectWithMessage('data_error', 'Office ID ' . $id . ' delete failed.', '../../../../admin/office.php');
    }
}

// Close the database connection.
$pdo = null;