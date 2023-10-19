<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/department.php';

// Delete department handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the user id from the form.
    $user_id = $_POST['delete_id'];
    $first_name = $_POST['fname'];
    $last_name = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];
    $password = $_POST['password'];

    // Delete the department and archive.
    try {
        $success = archiveDeletedDepartment($pdo, $user_id, $first_name, $last_name, $email, $phone, $password);

        if ($success === true) {
            $_SESSION['data_success'] = "Department Deleted Successfully!";
                header('location: ../../../../admin/department-account.php');
        }else{
            $_SESSION['data_error'] = "Department Deleted Failed!";
                header('location: ../../../../admin/department-account.php');
        }
    } catch(Exception $e) {
        // throw and error message if the request fails.
        throw new Exception('Archive department Failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}