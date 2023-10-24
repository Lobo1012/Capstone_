<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/customer_validate.php';
require_once __DIR__ . '/customer.php';

// Customer login form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['login-email'];
    $password = $_POST['login-password'];

    // Validate customer input and check for login errors.
    $error = customerLoginValidator($pdo, $email, $password);

    if ($error > 0) {
        // Redirect to the login page with an error message.
        redirectWithMessage('login-error', strval($error), '../../../../customer/index.php');
    } else {
        try {
            // Attempt to login the customer if validation passes.
            $success = customerLogin($pdo, $email, $password);

            if ($success === true) {
                // Redirect to the home page after successful login.
                redirectWithMessage('login-success', 'Login Successfully', '../../../../customer/index.php');
            }
        } catch(Exception $e) {
            // throw and error message if login fails.
            throw new Exception('Customer Login Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}