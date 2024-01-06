<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Department register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['register-first-name'];
    $last_name = $_POST['register-last-name'];
    $email = $_POST['register-email'];
    $phone = $_POST['register-phone'];
    $dept_name = $_POST['register-dept_name'];
    $password = $_POST['register-password'];
    $reenter_password = $_POST['reenter-password'];

    $error = departmentRegisterValidator($pdo, $first_name, $last_name, $email, $phone, $password, $reenter_password, $dept_name);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/department-account.php');
    } else {
        $success = departmentRegister($pdo, $first_name, $last_name, $email, $phone, $password, $dept_name);

        if ($success === true) {
            // Notification.
            $notif_type = "department account";
            $notif_message = "New department account request has been registered.";
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History
            $role = 'Admin';
            $message = 'Department account for '. $first_name .' '. $last_name .' has been registered by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Department account created successfully!', '../../../../admin/department-account.php');
        } else {
            redirectWithMessage('data_error', 'Department account create failed.', '../../../../admin/department-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;