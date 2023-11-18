<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/customer_validate.php';
require_once __DIR__ . '/customer.php';

if (isset($_GET["otp"]) && isset($_GET["email"])
&& isset($_GET["action"]) && ($_GET["action"]=="verify")
&& !isset($_POST["action"])){

    $entered_otp = $_GET["otp"];

    $error = customerOTPValidator($pdo, $entered_otp);

    if ($error > 0) {
        redirectWithMessage('register-error', strval($error), '../../../../customer/register-otp.php');
    } else {
        
        $customer_id = getAllCustomerIDByOTP($pdo, $entered_otp);
        $success = customerVerify($pdo, $customer_id);

        if ($success === true) {
            deleteOTP($pdo, $customer_id);
            redirectWithMessage('register-success', 'You are Verified!', '../../../../customer/index.php');
        } else {
            redirectWithMessage('register-error', 'Verify OTP failed.', '../../../../customer/register-otp.php');
        }
    }


}

// Close the database connection.
$pdo = null;