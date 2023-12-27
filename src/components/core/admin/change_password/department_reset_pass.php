<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/change_pass_validate.php';
require_once __DIR__ . '/change_pass.php';

// department change password handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $new_pass = $_POST['new-password'];
    $retype_new_pass = $_POST['retype-new-password'];

    // Validate change password inputs.
    $error = departmentResetPasswordValidator($pdo, $new_pass, $retype_new_pass, $email);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../department/reset-password.php');
    } else {
        // Reset department password.
        $success = departmentPasswordReset($pdo, $new_pass, $email);
    
        if ($success === true) {
            // Password reset successful, remove reset email from session
            unset($_SESSION['reset_email']);

            // History
            $role = 'Department';
            $message = ucfirst($_SESSION['department_name']) .' reset their password.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('register-success', 'Password Reset successfully!', '../../../../department/index.php');
        } else {
            redirectWithMessage('login-error', 'Passsword Reset failed.', '../../../../department/index.php');
        }
    }
}

// Close the database connection.
$pdo = null;