<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/admin_validate.php';
require_once __DIR__ . '/admin.php';

// Create Admin form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['register-first-name'];
    $middle_initial = $_POST['register-middle-initial'];
    $last_name = $_POST['register-last-name'];
    $username = $_POST['register-username'];
    $email = $_POST['register-email'];
    $phone = $_POST['register-phone'];
    $password = $_POST['register-password'];
    $reenter_password = $_POST['reenter-password'];

    $error = adminRegisterValidator($pdo, $first_name, $middle_initial, $last_name, $username, $email, $phone, $password, $reenter_password);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/admin-account.php');
    } else {
        $success = adminRegister($pdo, $first_name, $middle_initial, $last_name, $username, $email, $phone, $password);

        if ($success === true) {
            // Notification
            $notif_type = "admin account";
            $notif_message = "New admin account has been registered.";
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History
            $role = 'Admin';
            $message = 'Admin account '. $username .' has been registered by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            // Redirect to the admin acounts page after successful registration.
            redirectWithMessage('data_success', 'Admin account created successfully!', '../../../../admin/admin-account.php');
        } else {
            redirectWithMessage('data_error', 'Admin account create failed.', '../../../../admin/admin-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;