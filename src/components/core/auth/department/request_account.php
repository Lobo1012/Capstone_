<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Department request account handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['request-firstname'];
    $last_name = $_POST['request-lastname'];
    $email = $_POST['request-email'];
    $phone = $_POST['request-phone'];
    $password = $_POST['request-password'];
    $dept_name = $_POST['request-department'];

    $error = departmentRegisterValidator($pdo, $first_name, $last_name, $email, $phone, $password, $dept_name);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../department/request_account.php');
    } else {
        $success = departmentRequestAccount($pdo, $first_name, $last_name, $email, $phone, $password, $dept_name);

        if ($success === true) {
            redirectWithMessage('data_success', 'Department account requested successfully!', '../../../../department/request_account.php');
        } else {
            redirectWithMessage('data_error', 'Department account request failed.', '../../../../department/request_account.php');
        }
    }
}

// Close the database connection.
$pdo = null;