<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/cashier_validate.php';
require_once __DIR__ . '/cashier.php';

// cashier login form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['login-email'];
    $password = $_POST['login-password'];

    $error = approvalLoginValidator($pdo, $email, $password);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../cashier/index.php');
    } else {
        $success = cashierLogin($pdo, $email, $password);

        if ($success === true) {
            redirectWithMessage('login-success', 'Login success!', '../../../../cashier/home.php');
        } else {
            redirectWithMessage('login-error', 'Login failed.', '../../../../cashier/index.php');
        }
    }
}

// Close the database connection.
$pdo = null;