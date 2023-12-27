<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/change_pass_validate.php';
require_once __DIR__ . '/change_pass.php';

// Customer change password handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $new_pass = $_POST['new-password'];
    $retype_new_pass = $_POST['retype-new-password'];

    // Validate change password inputs.
    $error = customerResetPasswordValidator($pdo, $new_pass, $retype_new_pass, $email);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../customer/reset-password.php');
    } else {
        // Reset customer password.
        $success = customerPasswordReset($pdo, $new_pass, $email);
    
        if ($success === true) {
            // Password reset successful, remove reset email from session
            unset($_SESSION['reset_email']);

            // History
            $role = 'Customer';
            $message = ucfirst($_SESSION['customer_name']) .' reset their password.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('register-success', 'Password Reset successfully!', '../../../../customer/index.php');
        } else {
            redirectWithMessage('login-error', 'Passsword Reset failed.', '../../../../customer/index.php');
        }
    }
}

// Close the database connection.
$pdo = null;