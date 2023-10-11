<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/../../auth/customer/customer_auth.php';

// Delete customer handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the user id from the form.
    $user_id = $_POST['delete_id'];
    $first_name = $_POST['fname'];
    $last_name = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];
    $password = $_POST['password'];

    // Delete the user.
    $success = archiveDeletedCustomer($pdo, $user_id, $first_name, $last_name, $email, $phone, $password);
    if ($success) {
        messageRedirect('Customer deleted successfully.', '../../../../admin/customers.php');
    }
    messageRedirect('Customer deletion failed.', '../../../../admin/customers.php');

    // Close the database connection.
    $pdo = null;
}