<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/admin_validate.php';
require_once __DIR__ . '/admin.php';

// Admin register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['register-username'];
    $email = $_POST['register-email'];
    $phone = $_POST['register-phone'];
    $password = $_POST['register-password'];

    // Validate admin inputs and check for registration errors.
    $error = adminRegisterValidator($pdo, $username, $email, $phone, $password);

    if ($error > 0) {
        // Redirect to the admin account page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/admin-account.php');
    } else {
        try {
            // Attempt to register the approver if validation passes.
            $success = adminRegister($pdo, $username, $email, $phone, $password);

            if ($success === true) {
                // Redirect to the admin acounts page after successful registration.
                redirectWithMessage('data_success', 'Admin account created successfully!', '../../../../admin/admin-account.php');
            }
        } catch(Exception $e) {
            // throw and error message if registration fails.
            throw new Exception('Admin register failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}