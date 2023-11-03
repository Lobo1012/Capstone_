<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/customer.php';

// Delete customer handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first-name'];
    $last_name = $_POST['last-name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $status = $_POST['status'];
    $fees = (float)$_POST['fees'];
    $balance = (float)$_POST['balance'];
    $last_request = date('Y-m-d H:i:s', strtotime($_POST['last-request']));
    $user_id = $_POST['delete-id'];

    // Delete the customer and archive.
    try {
        // Attempt to archive the admin account.
        $success = archiveDeletedCustomer(
            $pdo,
            $first_name,
            $last_name,
            $email,
            $phone,
            $address,
            $password,
            $status,
            $fees,
            $balance,
            $last_request,
            $user_id
        );

        if ($success === true) {
            redirectWithMessage('data_success', 'Customer account ID "' . $user_id . '" deleted successfully!', '../../../../admin/customer-account.php');
        }
    } catch(Exception $e) {
        // Throw and error message if the request fails.
        throw new Exception('Archive customer account failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}