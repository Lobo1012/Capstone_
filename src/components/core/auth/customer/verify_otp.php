<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/customer_validate.php';
require_once __DIR__ . '/customer.php';

// Customer register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $entered_otp = $_POST['otp-1'] . $_POST['otp-2'] . $_POST['otp-3'] . $_POST['otp-4'] . $_POST['otp-5'] . $_POST['otp-6'];
    $customer_id = getAllCustomerIDByOTP($pdo, $entered_otp);

    // Validate customer input and check for registration errors.
    $error = customerOTPValidator($pdo, $entered_otp);

    if ($error > 0) {
        // Redirect to the registration page with an error message.
        redirectWithMessage('register-error', strval($error), '../../../../customer/register-otp.php');
    } else {
        try {
            // Attempt to register the customer if validation passes.
            $success = customerVerify($pdo, $customer_id);

            if ($success === true) {
                deleteOTP($pdo, $customer_id);
                // Redirect to the login page after successful registration.
                redirectWithMessage('register-success', 'You are Verified!', '../../../../customer/index.php');
            }
        } catch(Exception $e) {
            // throw and error message if registration fails.
            throw new Exception('Customer register failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}