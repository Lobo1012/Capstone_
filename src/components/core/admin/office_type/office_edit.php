<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/office_validate.php';
require_once __DIR__ . '/office.php';

// Edit office type handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['office-id'];
    $office_name = $_POST['office'];
    
    $error = officeTypeEditValidator($pdo, $office_name, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/office.php');    
    } else {
        $success = updateOfficeType($pdo, $office_name, $id);

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Office ID '. $id .' has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Office ID ' . $id . ' updated successfully!', '../../../../admin/office.php');
        } else {
            redirectWithMessage('data_error', 'Office ' . $id . ' update failed!', '../../../../admin/office.php');
        }
    }
}

// Close the database connection.
$pdo = null;