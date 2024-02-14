<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/office_validate.php';
require_once __DIR__ . '/office.php';

// Create office type handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $office_name = $_POST['office'];

    $error = officeTypeCreateValidator($pdo, $office_name);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/office.php');
    } else {
        $success = createOfficeType($pdo, $office_name);
            
        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Office '. $office_name .' has been created by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'New office created successfully!', '../../../../admin/office.php');
        } else {
            redirectWithMessage('data_error', 'Create office failed.', '../../../../admin/office.php');
        }
    }
}

// Close the database connection.
$pdo = null;