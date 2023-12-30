<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/approver_validate.php';
require_once __DIR__ . '/approver.php';

// Password reset form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['find-email'];

    $error = approverEmailValidator($pdo, $email);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../approver/find_account.php');
    } else {
        $approver = getApproverByEmail($pdo, $email);
        $user = $approver['first_name'] . ' ' . $approver['last_name'];
        date_default_timezone_set('Asia/Manila');
        $expFormat = mktime(date("H"), date("i"), date("s"), date("m")  , date("d")+1, date("Y"));
        $expDate = date("Y-m-d H:i:s",$expFormat);
        // Generate an OTP and send a password reset email
        $otp = generateOTP();

        $success = insertTempEmail($pdo, $email, $otp, $expDate);

        if ($success === true) {
            include_once '../../mail/approver-forgot-otp.php';
            redirectWithMessage('login-success', 'An email has been sent to you with instructions on how to reset your password.', '../../../../approver/find_account.php');
        } else {
            redirectWithMessage('login-error', 'Email Find Error.', '../../../../approver/index.php');
        }
    }
}

// Close the database connection.
$pdo = null;