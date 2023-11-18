<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../auth/admin/admin_validate.php';
require_once __DIR__ . '/../../auth/admin/admin.php';

// Admin login form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['admin-username'];
    $password = $_POST['admin-password'];

    $error = adminLoginValidator($pdo, $username, $password);
    
    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../admin/index.php');
    } else {
        $success = adminLogin($pdo, $username, $password);

        if ($success === true) {
            redirectWithMessage('login-success', 'Login success!', '../../../../admin/home.php');
        } else {
            redirectWithMessage('login-error', 'Login failed.', '../../../../admin/index.php');
        }
    }
}

// Close the database connection.
$pdo = null;