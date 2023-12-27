<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/change_pass_validate.php';
require_once __DIR__ . '/change_pass.php';

// Approver change password handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $current_pass = $_POST['current-pass'];
    $new_pass = $_POST['new-pass'];
    $retype_new_pass = $_POST['retype-new-pass'];

    // Validate change password inputs.
    $error = approverPasswordValidator($pdo, $current_pass, $new_pass, $retype_new_pass, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../approver/home.php');
    } else {
        // Update approver password.
        $success = approverPasswordUpdate($pdo, $new_pass, $id);
    
        if ($success === true) {
            // History
            $role = 'Approver';
            $message = ucfirst($_SESSION['approver_name']) .' changed their password.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Password updated successfully!', '../../../../approver/home.php');
        } else {
            redirectWithMessage('data_error', 'Passsword update failed.', '../../../../approver/home.php');
        }
    }
}

// Close the database connection.
$pdo = null;