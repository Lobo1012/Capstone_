<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile_validate.php';
require_once __DIR__ . '/profile.php';

// Approver profile update handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $photo = $_FILES['photo'];
    $id = $_POST['id'];

    // Validate update inputs
    $error = approverProfileValidator($pdo, $firstname, $lastname, $email, $phone, $photo, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../approver/home.php');
    } else {
        // Update approver profile
        $success = approverProfileUpdate($pdo, $firstname, $lastname, $email, $phone, $photo, $id);
    
        if ($success === true) {
            redirectWithMessage('data_success', 'Profile update successfully!', '../../../../approver/home.php');
        } else {
            redirectWithMessage('data_error', 'Profile update failed.', '../../../../approver/home.php');
        }
    }

    // Close the database connection.
    $pdo = null;
}