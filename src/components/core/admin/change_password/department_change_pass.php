<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/change_pass_validate.php';
require_once __DIR__ . '/change_pass.php';

// Department change password handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $current_pass = $_POST['current-pass'];
    $new_pass = $_POST['new-pass'];
    $retype_new_pass = $_POST['retype-new-pass'];

    // Validate change password inputs.
    $error = departmentPasswordValidator($pdo, $current_pass, $new_pass, $retype_new_pass, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../department/home.php');
    } else {
        // Update department password.
        $success = departmentPasswordUpdate($pdo, $new_pass, $id);
    
        if ($success === true) {
            // History
            $role = 'Department';
            $message = ucfirst($_SESSION['department_name']) .' changed their password.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Password updated successfully!', '../../../../department/home.php');
        } else {
            redirectWithMessage('data_error', 'Passsword update failed.', '../../../../department/home.php');
        }
    }
}

// Close the database connection.
$pdo = null;