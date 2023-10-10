<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/approver_validate.php';
require_once __DIR__ . '/approver.php';

// Approver register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['register-username'];
    $email = $_POST['register-email'];
    $phone = $_POST['register-phone'];
    $password = $_POST['register-password'];

    // Validate approver input and check for registration errors.
    $error = approverRegisterValidator($pdo, $username, $email, $phone, $password);

    if ($error > 0) {
        // Redirect to the registration page with an error message.
        messageRedirect(strval($error), '../../../../approver/register.php');
    } else {
        try {
            // Attempt to register the approver if validation passes.
            $success = approverRegister($pdo, $username, $email, $phone, $password);

            if ($success === true) {
                // Redirect to the login page after successful registration.
                messageRedirect('Register Success.', '../../../../approver/index.php');
            }
        } catch(Exception $e) {
            // throw and error message if registration fails.
            throw new Exception('Approver Register Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}