<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/approver_validate.php';
require_once __DIR__ . '/approver.php';

// Approver login form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['login-email'];
    $password = $_POST['login-password'];

    // Validate approver input and check for login errors.
    $error = approvalLoginValidator($pdo, $email, $password);

    if ($error > 0) {
        // Redirect to the login page with an error message.
        redirectWithMessage('login-error', strval($error), '../../../../approver/index.php');
    } else {
        try {
            // Attempt to login the approver if validation passes.
            $success = approverLogin($pdo, $email, $password);

            if ($success === true) {
                // Redirect to the home page after successful login.
                redirectWithMessage('login-success', 'Login success!', '../../../../approver/home.php');
            }
        } catch(Exception $e) {
            // throw and error message if login fails.
            throw new Exception('Approver login failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}