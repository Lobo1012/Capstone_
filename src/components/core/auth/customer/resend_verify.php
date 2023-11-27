<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/customer_validate.php';
require_once __DIR__ . '/customer.php';

// Resend OTP handler
if (!empty($_SESSION['verify_email']) && !empty($_SESSION['verify_user'])) {
    $email = $_SESSION['verify_email'];
    $otp = generateOTP();
    $user = $_SESSION['verify_user'];

    $success = resendOTP($pdo, $email, $otp);

    if ($success === true) {
        include_once '../../mail/register-otp.php';
        redirectWithMessage('register-success', 'New OTP has been Sent to your Email!', '../../../../customer/register-otp.php');
    } else {
        redirectWithMessage('register-error', 'Resend OTP failed.', '../../../../customer/register-otp.php');
    }
}

// Password reset form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['find-email'];

    $error = verifyEmailValidator($pdo, $email);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../customer/resend_verification.php');
    } else {
        $customer = getCustomerByEmail($pdo, $email);
        $user = $customer['first_name'] . ' ' . $customer['last_name'];
        // Generate an OTP and send a password reset email
        $otp = generateOTP();

        $success = resendOTP($pdo, $email, $otp);

        if ($success === true) {
            include_once '../../mail/register-otp.php';
            redirectWithMessage('register-success', 'OTP has been Sent to your Email!', '../../../../customer/register-otp.php');
        } else {
            redirectWithMessage('register-error', 'Send OTP failed.', '../../../../customer/resend_verification.php');
        }
    }
}


// Close the database connection.
$pdo = null;
