<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Department register form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['request-first-name'];
    $last_name = $_POST['request-last-name'];
    $email = $_POST['request-email'];
    $phone = $_POST['request-phone'];
    $dept_name = $_POST['request-dept_name'];
    $error = departmentAccountRequestValidator($pdo, $first_name, $last_name, $email, $phone, $password, $dept_name);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/department-account.php');
    } else {
        $success = departmentRegister($pdo, $first_name, $last_name, $email, $phone, $password, $dept_name);

        if ($success === true) {
            redirectWithMessage('data_success', 'Department account requested successfully!', '../../../../admin/department-account.php');
        } else {
            redirectWithMessage('data_error', 'Department account request failed.', '../../../../admin/department-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;