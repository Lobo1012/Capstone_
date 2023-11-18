<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/approver_validate.php';
require_once __DIR__ . '/approver.php';

if (
    isset($_GET["otp"]) && 
    isset($_GET["email"]) && 
    isset($_GET["action"]) && 
    ($_GET["action"] == "reset") && 
    !isset($_POST["action"])
) {
    $otp = $_GET["otp"];
    $email = $_GET["email"];
    $curDate = date("Y-m-d H:i:s");
    $error = approverResetValidator($pdo, $otp, $email, $curDate);

    if (!empty($error)) {
        redirectWithMessage('login-error', $error, '../../../../approver/find_account.php');
    } else {
        $_SESSION['reset_email'] = $email;
        redirectWithMessage('register-success', 'You can now reset your password!', '../../../../approver/reset-password.php');
    }
}

// Close the database connection.
$pdo = null;