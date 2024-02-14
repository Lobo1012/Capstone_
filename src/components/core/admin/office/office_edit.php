<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/office_validate.php';
require_once __DIR__ . '/office.php';

// Edit office account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $office_id = (int)$_POST['id'];
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];
    $office_name = $_POST['office_name'];

    $error = editOfficeValidator($pdo, $firstname, $lastname, $email, $phone, $office_name, $office_id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/office-account.php');
    } else {
        $success = updateOfficeUser($pdo, $firstname, $lastname, $email, $phone, $office_name, $office_id);

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Office account ID '. $office_id .' has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Office account ID "' . $office_id . '" updated successfully!', '../../../../admin/office-account.php');
        } else {
            redirectWithMessage('data_error', 'Office account ID "' . $office_id . '" update failed.', '../../../../admin/office-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;