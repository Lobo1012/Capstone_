<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/office_validate.php';
require_once __DIR__ . '/office.php';

// Office register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['register-first-name'];
    $last_name = $_POST['register-last-name'];
    $email = $_POST['register-email'];
    $phone = $_POST['register-phone'];
    $dept_name = $_POST['register-dept_name'];
    $password = $_POST['register-password'];
    $reenter_password = $_POST['reenter-password'];

    $error = officeRegisterValidator($pdo, $first_name, $last_name, $email, $phone, $password, $reenter_password, $dept_name);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/office-account.php');
    } else {
        $success = officeRegister($pdo, $first_name, $last_name, $email, $phone, $password, $dept_name);

        if ($success === true) {
            // Notification.
            $notif_type = "office account";
            $notif_message = "New office account request has been registered.";
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History
            $role = 'Admin';
            $message = 'Office account for '. $first_name .' '. $last_name .' has been registered by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Office account created successfully!', '../../../../admin/office-account.php');
        } else {
            redirectWithMessage('data_error', 'Office account create failed.', '../../../../admin/office-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;