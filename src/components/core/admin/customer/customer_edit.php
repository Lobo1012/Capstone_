<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/customer_validate.php';
require_once __DIR__ . '/customer.php';

// Edit customer account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = (int)$_POST['id'];
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];
    $address = $_POST['address'];

    $error = editCustomerValidator($pdo, $firstname, $lastname, $email, $phone, $address, $customer_id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/customer-account.php');
    } else {
        $success = updateCustomer($pdo, $firstname, $lastname, $email, $phone, $address, $customer_id);

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Customer account ID '. $customer_id .' has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Customer account ID "' .  $customer_id . '" updated successfully!', '../../../../admin/customer-account.php');
        } else {
            redirectWithMessage('data_error', 'Customer account ID "' .  $customer_id . '" update failed.', '../../../../admin/customer-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;