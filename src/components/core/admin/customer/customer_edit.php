<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/../../admin/customer/customer.php';
require_once __DIR__ . '/../../admin/customer/customer_validate.php';

// Edit customer handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['update_id'];
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];

    // Validate user input and check for edit customer errors.
    $error = editCustomerValidator($pdo, $id, $firstname, $lastname, $email, $phone);

    if ($error > 0) {
        // Redirect to the edit customer page with an error message.
        messageRedirect(strval($error), '../../../../admin/customers.php');
    } else {
        try {
            // Attempt to edit customer the user if validation passes.
            $success = updateCustomer($pdo, $id, $firstname, $lastname, $email, $phone);

            if ($success === true) {
                // Redirect to the home page after successful edit customer.
                messageRedirect('Update Success.','../../../../admin/customers.php');
            }
        } catch(Exception $e) {
            // throw and error message if edit customer fails.
            throw new Exception('Edit Customer Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}