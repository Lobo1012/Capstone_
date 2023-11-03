<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile_validate.php';
require_once __DIR__ . '/profile.php';

// Admin profile update handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $photo = $_FILES['photo'];
    $id = $_POST['id'];

    // Validate update inputs
    $error = adminProfileValidator($pdo, $username, $email, $phone, $photo, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/home.php');
    } else {
        // Update admin profile
        $success = adminProfileUpdate($pdo, $username, $email, $phone, $photo, $id);
    
        if ($success === true) {
            redirectWithMessage('data_success', 'Admin profile ID "' . $id . '" update successfully!', '../../../../admin/home.php');
        } else {
            redirectWithMessage('data_error', 'Admin profile ID "' . $id . '"  update failed.', '../../../../admin/home.php');
        }
    }

    // Close the database connection.
    $pdo = null;
}