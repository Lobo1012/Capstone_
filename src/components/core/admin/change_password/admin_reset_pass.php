<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/change_pass_validate.php';
require_once __DIR__ . '/change_pass.php';

// admin change password handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $new_pass = $_POST['new-password'];
    $retype_new_pass = $_POST['retype-new-password'];

    // Validate change password inputs.
    $error = adminResetPasswordValidator($pdo, $new_pass, $retype_new_pass, $email);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../admin/reset-password.php');
    } else {
        // Reset admin password.
        $success = adminPasswordReset($pdo, $new_pass, $email);
    
        if ($success === true) {
            // Password reset successful, remove reset email from session
            unset($_SESSION['reset_email']);

            // History
            $role = 'Admin';
            $message = ucfirst($_SESSION['username']) .' reset their password.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('register-success', 'Password Reset successfully!', '../../../../admin/index.php');
        } else {
            redirectWithMessage('login-error', 'Passsword Reset failed.', '../../../../admin/index.php');
        }
    }
}

// Close the database connection.
$pdo = null;