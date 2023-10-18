<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/department.php';
require_once __DIR__ . '/department_validate.php';

// Edit department handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $dept_name = $_POST['dept_name'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];

    // Validate department input and check for edit department errors.
    $error = editDepartmentValidator($pdo, $id, $firstname, $lastname, $email, $phone);

    if ($error > 0) {
        // Redirect to the edit department page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/department-account.php');
    } else {
        try {
            // Attempt to edit department if validation passes.
            $success = updateDepartmentUser($pdo, $id, $firstname, $lastname, $email, $phone, $dept_name);
            if ($success === true) {
                // Redirect to the home page after successful edit department.
                redirectWithMessage('data_success', 'The data for Department user id no. '.$id.' has been updated successfully.', '../../../../admin/department-account.php');
            }
        } catch(Exception $e) {
            // throw and error message if edit department fails.
            throw new Exception('Edit department Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}