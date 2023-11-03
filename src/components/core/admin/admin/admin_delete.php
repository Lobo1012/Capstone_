<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/admin_validate.php';
require_once __DIR__ . '/admin.php';

// Archive approver handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $status = $_POST['status'];
    $admin_id = (int)$_POST['delete-id'];

    $error = isMasterAdmin($pdo, $admin_id);

    if ($error === true) {
        redirectWithMessage('data_error', 'Master Admin ID "' . $admin_id . '" cannot be deleted.', '../../../../admin/admin-account.php');
    } else {
        try {
            // Attempt to archive the admin account.
            $success = archiveDeletedAdmin($pdo, $username, $email, $phone, $password, $status, $admin_id);
    
            if ($success === true) {
                redirectWithMessage('data_success', 'Admin account ID "' . $admin_id . '" deleted successfully!', '../../../../admin/admin-account.php');
            }
        } catch(Exception $e) {
            // Throw an error message if approver account archive fails.
            throw new Exception('Admin account archive failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}