<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/office_validate.php';
require_once __DIR__ . '/office.php';

// Office login form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['office-email'];
    $password = $_POST['office-password'];

    $error = officeLoginValidator($pdo, $email, $password);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../office/index.php');
    } else {
        $success = officeLogin($pdo, $email, $password);

        if ($success === true) {
            redirectWithMessage('login-success', 'Login success!', '../../../../office/home.php');
        } else {
            redirectWithMessage('login-error', 'Login failed.', '../../../../office/index.php');
        }
    }
}

// Close the database connection.
$pdo = null;