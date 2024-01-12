<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/customer_validate.php';
require_once __DIR__ . '/customer.php';

// Get the ID of the selected venue.
if (isset($_SESSION['selected_venue'])) {
    $selected_venue = $_SESSION['selected_venue'];
}

// Customer verify OTP form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered_otp = $_POST['otp-1'] . $_POST['otp-2'] . $_POST['otp-3'] . $_POST['otp-4'] . $_POST['otp-5'] . $_POST['otp-6'];

    $error = customerOTPValidator($pdo, $entered_otp);
    
    if ($error > 0) {
        redirectWithMessage('register-error', strval($error), '../../../../customer/register-otp.php');
    } else {
        
        $customer_id = getAllCustomerIDByOTP($pdo, $entered_otp);
        $success = customerVerify($pdo, $customer_id);

        if ($success === true) {
            deleteOTP($pdo, $customer_id);

            if (empty($selected_venue)) {                
                redirectWithMessage('register-success', 'You are Verified!', '../../../../customer/index.php');
            } else {
                redirectWithMessage('register-success', 'You are Verified!', '../../../../customer/index.php?selected_venue=' . $selected_venue);
            }
        } else {
            redirectWithMessage('register-error', 'Verify OTP failed.', '../../../../customer/register-otp.php');
        }
    }
}


// Close the database connection.
$pdo = null;