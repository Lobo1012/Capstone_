<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/change_pass_validate.php';
require_once __DIR__ . '/change_pass.php';

// Admin change password handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $current_pass = $_POST['current-pass'];
    $new_pass = $_POST['new-pass'];
    $retype_new_pass = $_POST['retype-new-pass'];

    // Validate change password inputs.
    $error = adminPasswordValidator($pdo, $current_pass, $new_pass, $retype_new_pass, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/home.php');
    } else {
        // Update admin password.
        $success = adminPasswordUpdate($pdo, $new_pass, $id);
    
        if ($success === true) {
            // History
            $role = 'Admin';
            $message = ucfirst($_SESSION['username']) .' changed their password.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Admin password updated successfully!', '../../../../admin/home.php');
        } else {
            redirectWithMessage('data_error', 'Admin passsword update failed.', '../../../../admin/home.php');
        }
    }
}

// Close the database connection.
$pdo = null;