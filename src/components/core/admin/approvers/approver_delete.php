<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/approver.php';

// Archive approver handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $approver_id = (int)$_POST['delete_id'];
    $first_name = $_POST['first-name'];
    $last_name = $_POST['last-name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $status = $_POST['status'];

    try {
        // Attempt to archive the approver account.
        $success = archiveDeletedApprover($pdo, $approver_id, $first_name, $last_name, $email, $phone, $password, $status);

        if ($success === true) {
            redirectWithMessage('data_success', 'Approver account ID "' . $approver_id . '" deleted successfully!', '../../../../admin/approver-account.php');
        }
    } catch(Exception $e) {
        // Throw an error message if approver account archive fails.
        throw new Exception('Approver account archive failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}