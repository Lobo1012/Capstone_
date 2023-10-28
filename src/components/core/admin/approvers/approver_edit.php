<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/approver.php';
require_once __DIR__ . '/approver_validate.php';

// Edit approver handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];

    // Validate approver input and check for edit approver errors.
    $error = editapproverValidator($pdo, $id, $firstname, $lastname, $email, $phone);

    if ($error > 0) {
        // Redirect to the edit approver page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/approver-account.php');
    } else {
        try {
            // Attempt to edit approver if validation passes.
            $success = updateapprover($pdo, $id, $firstname, $lastname, $email, $phone);
            
            if ($success === true) {
                // Redirect to the home page after successful edit approver.
                redirectWithMessage('data_success', 'The data for Id number '.$id.' has been updated successfully!', '../../../../admin/approver-account.php');
            }
        } catch(Exception $e) {
            // throw and error message if edit approver fails.
            throw new Exception('Edit approver failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}