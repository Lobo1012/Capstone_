<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/customer.php';
require_once __DIR__ . '/customer_validate.php';

// Edit customer handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];
    $address = $_POST['address'];

    // Validate customer input and check for edit customer errors.
    $error = editCustomerValidator($pdo, $id, $firstname, $lastname, $email, $phone, $address);

    if ($error > 0) {
        // Redirect to the edit customer page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/customer-account.php');
    } else {
        try {
            // Attempt to edit customer if validation passes.
            $success = updateCustomer($pdo, $id, $firstname, $lastname, $email, $phone, $address);
            if ($success === true) {
                // Redirect to the customer accounts page after successful edit customer.
                redirectWithMessage('data_success', 'Customer account ID "' . $id . '" updated successfully!', '../../../../admin/customer-account.php');
            }
        } catch(Exception $e) {
            // Throw and error message if edit customer fails.
            throw new Exception('Edit customer failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}