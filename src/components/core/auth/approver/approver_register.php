<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/approver_validate.php';
require_once __DIR__ . '/approver.php';

// Approver register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['register-firstname'];
    $last_name = $_POST['register-lastname'];
    $email = $_POST['register-email'];
    $phone = $_POST['register-phone'];
    $password = $_POST['register-password'];

    // Validate approver input and check for registration errors.
    $error = approverRegisterValidator($pdo, $first_name, $last_name, $email, $phone, $password);

    if ($error > 0) {
        // Redirect to the registration page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/approver-account.php');
    } else {
        try {
            // Attempt to register the approver if validation passes.
            $success = approverRegister($pdo, $first_name, $last_name, $email, $phone, $password);

            if ($success === true) {
                // Redirect to the login page after successful registration.
                redirectWithMessage('data_success', 'Approver account created successfully!', '../../../../admin/approver-account.php');
            }
        } catch(Exception $e) {
            // throw and error message if registration fails.
            throw new Exception('Approver register failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}