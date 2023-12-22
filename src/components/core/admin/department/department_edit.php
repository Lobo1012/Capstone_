<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Edit department account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dept_id = (int)$_POST['id'];
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];
    $dept_name = $_POST['dept_name'];

    $error = editDepartmentValidator($pdo, $firstname, $lastname, $email, $phone, $dept_name, $dept_id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/department-account.php');
    } else {
        $success = updateDepartmentUser($pdo, $firstname, $lastname, $email, $phone, $dept_name, $dept_id);

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Department account ID '. $dept_id .' has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Department account ID "' . $dept_id . '" updated successfully!', '../../../../admin/department-account.php');
        } else {
            redirectWithMessage('data_error', 'Department account ID "' . $dept_id . '" update failed.', '../../../../admin/department-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;