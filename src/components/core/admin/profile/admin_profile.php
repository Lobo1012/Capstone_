<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/profile_validate.php';
require_once __DIR__ . '/profile.php';

// Admin profile update handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $first_name = $_POST['first-name'];
    $middle_initial = $_POST['middle-initial'];
    $last_name = $_POST['last-name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $photo = $_FILES['photo'];

    // Validate update inputs
    $error = adminProfileValidator($pdo, $first_name, $middle_initial, $last_name, $username, $email, $phone, $photo, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/home.php');
    } else {
        // Update admin profile
        $success = adminProfileUpdate($pdo, $first_name, $middle_initial, $last_name, $username, $email, $phone, $photo, $id);
    
        if ($success === true) {
            // History
            $role = 'Admin';
            $message = ucfirst($username) .' updated their profile.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Admin updated successfully!', '../../../../admin/home.php');
        } else {
            redirectWithMessage('data_error', 'Admin update failed.', '../../../../admin/home.php');
        }
    }
}

// Close the database connection.
$pdo = null;