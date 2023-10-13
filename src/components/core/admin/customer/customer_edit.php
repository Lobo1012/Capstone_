<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/customer.php';
require_once __DIR__ . '/customer_validate.php';

// Edit customer handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];

    // Validate customer input and check for edit customer errors.
    $error = editCustomerValidator($pdo, $id, $firstname, $lastname, $email, $phone);

    if ($error > 0) {
        // Redirect to the edit customer page with an error message.
        $_SESSION['error'] = $_SESSION['customer-msg'];
        header('location: ../../../../admin/customer-account.php');
    } else {
        try {
            // Attempt to edit customer if validation passes.
            $success = updateCustomer($pdo, $id, $firstname, $lastname, $email, $phone);
            if ($success === true) {
                // Redirect to the home page after successful edit customer.
                $_SESSION['success'] = $_SESSION['customer-success'];
                header('location: ../../../../admin/customer-account.php');
            }
        } catch(Exception $e) {
            // throw and error message if edit customer fails.
            throw new Exception('Edit Customer Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}