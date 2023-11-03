<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/department.php';

// Archive approver handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first-name'];
    $last_name = $_POST['last-name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $department_name = $_POST['department-name'];
    $status = $_POST['status'];
    $last_request = date('Y-m-d H:i:s', strtotime($_POST['last-request']));
    $department_id = (int)$_POST['delete-id'];

    try {
        // Attempt to archive the department account.
        $success = archiveDeletedDepartmentUser(
            $pdo,
            $first_name, 
            $last_name, 
            $email, 
            $phone, 
            $password,
            $department_name,
            $status,
            $last_request,
            $department_id
        );

        if ($success === true) {
            redirectWithMessage('data_success', 'Department account ID "' . $department_id . '" deleted successfully!', '../../../../admin/department-account.php');
        }
    } catch(Exception $e) {
        // Throw an error message if department account archive fails.
        throw new Exception('Department account archive failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}