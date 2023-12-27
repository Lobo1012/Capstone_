<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/profile_validate.php';
require_once __DIR__ . '/profile.php';

// Customer profile update handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $photo = $_FILES['photo'];

    // Customer update inputs
    $error = customerProfileValidator($pdo, $firstname, $lastname, $email, $phone, $address, $photo, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../customer/home.php');
    } else {
        // Update customer profile
        $success = customerProfileUpdate($pdo, $firstname, $lastname, $email, $phone,  $address, $photo, $id);
    
        if ($success === true) {
            // History
            $role = 'Customer';
            $message = ucfirst($firstname) .' '. ucfirst($lastname) .' updated their profile.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Profile updated successfully!', '../../../../customer/home.php');
        } else {
            redirectWithMessage('data_error', 'Profile update failed.', '../../../../customer/home.php');
        }
    }
}

// Close the database connection.
$pdo = null;