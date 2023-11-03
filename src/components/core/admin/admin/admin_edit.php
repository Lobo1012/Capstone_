<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/admin_validate.php';
require_once __DIR__ . '/admin.php';

// Edit admin handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = $_POST['id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Validate admin input and check for edit admin errors.
    $error = editAdminValidator($pdo, $username, $email, $phone, $admin_id);

    if ($error > 0) {
        // Redirect to the admin accounts page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/admin-account.php');
    } else {
        try {
            // Attempt to edit admin if validation passes.
            $success = updateAdmin($pdo, $username, $email, $phone, $admin_id);
            
            if ($success === true) {
                // Redirect to the admin accounts page after successful edit the admin.
                redirectWithMessage('data_success', 'Admin account ID "' . $admin_id . '" updated successfully!', '../../../../admin/admin-account.php');
            }
        } catch(Exception $e) {
            // throw and error message if edit admin fails.
            throw new Exception('Edit approver failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}