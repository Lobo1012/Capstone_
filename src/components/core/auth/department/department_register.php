<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Department register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['register-first-name'];
    $last_name = $_POST['register-last-name'];
    $email = $_POST['register-email'];
    $phone = $_POST['register-phone'];
    $password = $_POST['register-password'];

    // Validate department input and check for registration errors.
    $error = departmentRegisterValidator($pdo, $first_name, $last_name, $email, $phone, $password);

    if ($error > 0) {
        // Redirect to the registration page with an error message.
<<<<<<< Updated upstream
        redirectWithMessage('register-error', strval($error), '../../../../admin/department-account.php');
=======
        redirectWithMessage('error', strval($error), '../../../../admin/department-account.php');
>>>>>>> Stashed changes
    } else {
        try {
            // Attempt to register the department if validation passes.
            $success = departmentRegister($pdo, $first_name, $last_name, $email, $phone, $password);

            if ($success === true) {
                // Redirect to the login page after successful registration.
<<<<<<< Updated upstream
                redirectWithMessage('register-success', 'Register Success.', '../../../../admin/department-account.php');
=======
                redirectWithMessage('success', 'Register Success.', '../../../../admin/department-account.php');
>>>>>>> Stashed changes
            }
        } catch(Exception $e) {
            // throw and error message if registration fails.
            throw new Exception('Department Register Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}