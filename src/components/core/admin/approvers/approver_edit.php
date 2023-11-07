<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/approver.php';
require_once __DIR__ . '/approver_validate.php';

// Edit Approver account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];

    $error = editapproverValidator($pdo, $firstname, $lastname, $email, $phone, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/approver-account.php');
    } else {
        $success = updateApprover($pdo, $firstname, $lastname, $email, $phone, $id);
        
        if ($success === true) {
            redirectWithMessage('data_success', 'Approver account ID "' . $id . '" updated successfully!', '../../../../admin/approver-account.php');
        } else {
            redirectWithMessage('data_error', 'Approver account ID "' . $id . '" update failed.', '../../../../admin/approver-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;