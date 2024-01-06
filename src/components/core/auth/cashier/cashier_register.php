<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/cashier_validate.php';
require_once __DIR__ . '/cashier.php';

// cashier register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['register-firstname'];
    $last_name = $_POST['register-lastname'];
    $email = $_POST['register-email'];
    $phone = $_POST['register-phone'];
    $password = $_POST['register-password'];
    $reenter_password = $_POST['reenter-password'];

    $error = cashierRegisterValidator($pdo, $first_name, $last_name, $email, $phone, $password, $reenter_password);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/cashier-account.php');
    } else {
        $success = cashierRegister($pdo, $first_name, $last_name, $email, $phone, $password);

        if ($success === true) {
            // Notification.
            $notif_type = "cashier account";
            $notif_message = "New cashier account has been registered.";
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History.
            $role = 'Admin';
            $message = 'Cashier account '. $first_name .' '. $last_name .' has been registered by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'cashier account created successfully!', '../../../../admin/cashier-account.php');
        } else {
            redirectWithMessage('data_error', 'cashier account create failed.', '../../../../admin/cashier-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;