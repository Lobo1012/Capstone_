<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/customer_validate.php';
require_once __DIR__ . '/customer.php';

// Customer login form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['login-email'];
    $password = $_POST['login-password'];

    $error = customerLoginValidator($pdo, $email, $password);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../customer/index.php');
    } else {
        $success = customerLogin($pdo, $email, $password);

        if ($success === true) {
            redirectWithMessage('login-success', 'Login success!', '../../../../customer/home.php');
        } else {
            redirectWithMessage('login-error', 'Login failed.', '../../../../customer/index.php');
        }
    }
}

 // Close the database connection.
 $pdo = null;