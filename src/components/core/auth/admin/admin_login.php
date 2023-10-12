<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/../../auth/admin/admin_validate.php';
require_once __DIR__ . '/../../auth/admin/admin.php';


// Admin login form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['admin-username'];
    $password = $_POST['admin-password'];

    // Validate admin input and check for login errors.
    $error = adminLoginValidator($pdo, $username, $password);

    if ($error > 0) {
        // Redirect to the login page with an error message.
        messageRedirect(strval($error), '../../../../admin/index.php');
    } else {
        try {
            // Attempt to login the admin if validation passes.
            $success = adminLogin($pdo, $username, $password);

            if ($success === true) {
                // Redirect to the home page after successful login.
                $_SESSION['success'] = 'Logined Successfully';
                header('location: ../../../../admin/home.php');
            }
        } catch(Exception $e) {
            // throw and error message if login fails.
            throw new Exception('Login Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}