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
    $entered_otp = $_POST['otp-1'] . $_POST['otp-2'] . $_POST['otp-3'] . $_POST['otp-4'] . $_POST['otp-5'] . $_POST['otp-6'];

    redirect('../../../../customer/register-otp.php');
    
    $otp = generateOTP();
    $user = $first_name . ' ' . $last_name;

    

    if ($entered_otp !== $otp) {
        include_once '../../mail/send_approve-token.php';
        redirectWithMessage('register-error', 'Incorrect OTP', '../../../../customer/register-otp.php');
    } else {
        $success = customerRegister($pdo, $first_name, $last_name, $email, $phone, $address, $password, $entered_otp);
        redirectWithMessage('register-success', 'Register Success!', '../../../../customer/index.php');
    }

    $pdo = null;
}




    // 6 digit OTP generator

    // redirectWithMessage('register-error', strval($error), '../../../../customer/register.php');


    // // Validate customer input and check for registration errors.
    // $error = customerRegisterValidator($pdo, $first_name, $last_name, $email, $phone, $address, $password);

    // if ($error > 0) {
    //     // Redirect to the registration page with an error message.
    //     redirectWithMessage('register-error', strval($error), '../../../../customer/register.php');
    // } else {
    //     try {
    //         // Attempt to register the customer if validation passes.
    //         $success = customerRegister($pdo, $first_name, $last_name, $email, $phone, $address, $password);

    //         if ($success === true) {
    //             // Redirect to the login page after successful registration.
    //             redirectWithMessage('register-success', 'Register success!', '../../../../customer/index.php');
    //         }
    //     } catch(Exception $e) {
    //         // throw and error message if registration fails.
    //         throw new Exception('Customer register failed. Error: ' . $e->getMessage());
    //     }
    // }

    // Close the database connection.
//     $pdo = null;
// }