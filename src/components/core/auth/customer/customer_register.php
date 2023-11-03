<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/customer_validate.php';
require_once __DIR__ . '/customer.php';

// Customer register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['register-first-name'];
    $last_name = $_POST['register-last-name'];
    $email = $_POST['register-email'];
    $phone = $_POST['register-phone'];
    $address = $_POST['register-address'];
    $password = $_POST['register-password'];
    
    $otp = generateOTP();
    $user = $first_name . ' ' . $last_name;


    // Validate customer input and check for registration errors.
    $error = customerRegisterValidator($pdo, $first_name, $last_name, $email, $phone, $address, $password);

    if ($error > 0) {
        // Redirect to the registration page with an error message.
        redirectWithMessage('register-error', strval($error), '../../../../customer/register.php');
    } else {
        try {
            // Attempt to register the customer if validation passes.
            $success = customerRegister($pdo, $first_name, $last_name, $email, $phone, $address, $password, $otp);

            if ($success === true) {
                include_once '../../mail/register-otp.php';
                // Redirect to the login page after successful registration.
                redirectWithMessage('register-success', 'OTP has been Sent to your Email!', '../../../../customer/register-otp.php');
            }
        } catch(Exception $e) {
            // throw and error message if registration fails.
            throw new Exception('Invalid OTP. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}