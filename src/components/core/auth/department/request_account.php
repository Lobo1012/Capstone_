<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Department request account handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['request-firstname'];
    $last_name = $_POST['request-lastname'];
    $email = $_POST['request-email'];
    $phone = $_POST['request-phone'];
    $password = $_POST['request-password'];
    $dept_name = $_POST['request-department'];

    $error = departmentRegisterValidator($pdo, $first_name, $last_name, $email, $phone, $password, $dept_name);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../department/request_account.php');
    } else {
        $success = departmentRequestAccount($pdo, $first_name, $last_name, $email, $phone, $password, $dept_name);

        if ($success === true) {
            // Notification
            $notif_type = "department account";
            $notif_message = "New department account request has been added.";
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History
            $role = 'Department';
            $message = 'New department account request from '. $first_name .' '. $last_name .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('login-success', 'Your account request has been submitted. We will review and notify you once your account is approved.', '../../../../department/index.php');
        } else {
            redirectWithMessage('login-error', 'Department account request failed.', '../../../../department/request_account.php');
        }
    }
}

// Close the database connection.
$pdo = null;