<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/admin_validate.php';
require_once __DIR__ . '/admin.php';

// Edit admin account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = (int)$_POST['id'];
    $first_name = $_POST['first-name'];
    $middle_initial = $_POST['middle-initial'];
    $last_name = $_POST['last-name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $error = editAdminValidator($pdo, $first_name, $middle_initial, $last_name, $username, $email, $phone, $admin_id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/admin-account.php');
    } else {
        $success = updateAdmin($pdo, $first_name, $middle_initial, $last_name, $username, $email, $phone, $admin_id);

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Admin account ID '. $admin_id .' has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);
            
            redirectWithMessage('data_success', 'Admin account ID "' . $admin_id . '" updated successfully!', '../../../../admin/admin-account.php');
        } else {
            redirectWithMessage('data_error', 'Admin account ID "' . $admin_id . '" update failed', '../../../../admin/admin-account.php');
        }

    }
}

// Close the database connection.
$pdo = null;