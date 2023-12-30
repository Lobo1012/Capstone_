<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Password reset form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['find-email'];

    $error = departmentEmailValidator($pdo, $email);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../department/find_account.php');
    } else {
        $department = getDepartmentByEmail($pdo, $email);
        $user = $department['first_name'] . ' ' . $department['last_name'];
        date_default_timezone_set('Asia/Manila');
        $expFormat = mktime(date("H"), date("i"), date("s"), date("m")  , date("d")+1, date("Y"));
        $expDate = date("Y-m-d H:i:s",$expFormat);
        // Generate an OTP and send a password reset email
        $otp = generateOTP();

        $success = insertTempEmail($pdo, $email, $otp, $expDate);

        if ($success === true) {
            include_once '../../mail/department-forgot-otp.php';
            redirectWithMessage('login-success', 'An email has been sent to you with instructions on how to reset your password.', '../../../../department/find_account.php');
        } else {
            redirectWithMessage('login-error', 'Email Find Error.', '../../../../department/index.php');
        }
    }
}

// Close the database connection.
$pdo = null;