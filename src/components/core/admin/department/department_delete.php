<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/department.php';

// Archive approver handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $department_id = (int)$_POST['department-id'];
    $first_name = $_POST['first-name'];
    $last_name = $_POST['last-name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $department_name = $_POST['department-name'];
    $status = $_POST['status'];

    try {
        // Attempt to archive the department account.
        $success = archiveDeletedDepartmentUser($pdo, $department_id, $first_name, $last_name, $email, $phone, $password, $department_name, $status);

        if ($success === true) {
            redirectWithMessage('data_success', 'Department user account ID ' . $department_id . ' deleted successfully!', '../../../../admin/department-account.php');
        }
    } catch(Exception $e) {
        // Throw an error message if department account archive fails.
        throw new Exception('Department account archive failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}