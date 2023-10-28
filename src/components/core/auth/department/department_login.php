<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Department login form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['department-email'];
    $password = $_POST['department-password'];

    // Validate department input and check for login errors.
    $error = departmentLoginValidator($pdo, $email, $password);

    if ($error > 0) {
        // Redirect to the login page with an error message.
        redirectWithMessage('login-error', strval($error), '../../../../department/index.php');
    } else {
        try {
            // Attempt to login the department if validation passes.
            $success = departmentLogin($pdo, $email, $password);

            if ($success === true) {
                // Redirect to the home page after successful login.
                redirectWithMessage('login-success', 'Login success!', '../../../../department/home.php');
            }
        } catch(Exception $e) {
            // throw and error message if login fails.
            throw new Exception('Department login failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}