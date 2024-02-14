<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/profile_validate.php';
require_once __DIR__ . '/profile.php';

// Office profile update handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $office = $_POST['office'];
    $photo = $_FILES['photo'];

    // Office update inputs
    $error = officeProfileValidator($pdo, $firstname, $lastname, $email, $phone, $office, $photo, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../office/home.php');
    } else {
        // Update office profile
        $success = officeProfileUpdate($pdo, $firstname, $lastname, $email, $phone, $office, $photo, $id);
    
        if ($success === true) {
            // History
            $role = 'Office';
            $message = ucfirst($firstname) .' '. ucfirst($lastname) .' updated their profile.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Profile updated successfully!', '../../../../office/home.php');
        } else {
            redirectWithMessage('data_error', 'Profile update failed.', '../../../../office/home.php');
        }
    }
}

// Close the database connection.
$pdo = null;