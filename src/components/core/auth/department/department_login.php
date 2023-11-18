<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Department login form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['department-email'];
    $password = $_POST['department-password'];

    $error = departmentLoginValidator($pdo, $email, $password);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../department/index.php');
    } else {
        $success = departmentLogin($pdo, $email, $password);

        if ($success === true) {
            redirectWithMessage('login-success', 'Login success!', '../../../../department/home.php');
        } else {
            redirectWithMessage('login-error', 'Login failed.', '../../../../department/index.php');
        }
    }
}

// Close the database connection.
$pdo = null;