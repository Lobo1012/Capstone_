<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/approver_validate.php';
require_once __DIR__ . '/approver.php';

// Approver register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['register-firstname'];
    $last_name = $_POST['register-lastname'];
    $email = $_POST['register-email'];
    $phone = $_POST['register-phone'];
    $password = $_POST['register-password'];

    $error = approverRegisterValidator($pdo, $first_name, $last_name, $email, $phone, $password);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/approver-account.php');
    } else {
        $success = approverRegister($pdo, $first_name, $last_name, $email, $phone, $password);
        
        if ($success === true) {
            // Notification.
            $notif_type = "approver account";
            $notif_message = "New approver account has been registered.";
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History
            $role = 'Admin';
            $message = 'New approver account '. $first_name .' '. $last_name .' has been registered by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Approver account created successfully!', '../../../../admin/approver-account.php');
        } else {
            redirectWithMessage('data_error', 'Approver account create failed.', '../../../../admin/approver-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;