<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile_validate.php';
require_once __DIR__ . '/profile.php';

// Department profile update handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $photo = $_FILES['photo'];
    $id = $_POST['id'];

    // department update inputs
    $error = departmentProfileValidator($pdo, $firstname, $lastname, $email, $phone, $department, $photo, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../department/home.php');
    } else {
        // Update department profile
        $success = departmentProfileUpdate($pdo, $firstname, $lastname, $email, $phone, $department, $photo, $id);
    
        if ($success === true) {
            redirectWithMessage('data_success', 'Profile update successfully!', '../../../../department/home.php');
        } else {
            redirectWithMessage('data_error', 'Profile update failed.', '../../../../department/home.php');
        }
    }

    // Close the database connection.
    $pdo = null;
}