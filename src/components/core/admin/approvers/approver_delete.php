<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/approver.php';

// Delete approver handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the user id from the form.
    $user_id = $_POST['delete_id'];
    $first_name = $_POST['fname'];
    $last_name = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];
    $password = $_POST['password'];

    // Delete the approver and archive.
    try {
        $success = archiveDeletedApprover($pdo, $user_id, $first_name, $last_name, $email, $phone, $password);

        if ($success === true) {
            $_SESSION['data_success'] = "approver Deleted Successfully!";
                header('location: ../../../../admin/approver-account.php');
        }else{
            $_SESSION['data_error'] = "approver Deleted Failed!";
                header('location: ../../../../admin/approver-account.php');
        }
    } catch(Exception $e) {
        // throw and error message if the request fails.
        throw new Exception('Archive approver Failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}