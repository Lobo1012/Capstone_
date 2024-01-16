<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/terms_validate.php';
require_once __DIR__ . '/terms.php';

// Update customer terms and conditions handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $error = editTermsValidator($pdo, $title, $description, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/terms_and_conditions.php');
    } else {
        $success = updateCustomerTerms($pdo, $title, $description, $id);

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Customer terms and conditions has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Customer terms and conditions updated successfully!', '../../../../admin/terms_and_conditions.php');
        } else {
            redirectWithMessage('data_error', 'Customer terms and conditions update failed.', '../../../../admin/terms_and_conditions.php');
        }
    }
}

// Close the database connection.
$pdo = null;