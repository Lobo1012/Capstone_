<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/terms_validate.php';
require_once __DIR__ . '/terms.php';

// Create customer terms and conditions handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $error = createTermsValidator($title, $description);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/terms_and_conditions.php');
    } else {
        $success = createCustomerTerms($pdo, $title, $description);

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = $_SESSION['username'] .' added a new terms and conditions for customer.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Customer terms and conditions created successfully!', '../../../../admin/terms_and_conditions.php');
        } else {
            redirectWithMessage('data_error', 'Customer terms and conditions create failed.', '../../../../admin/terms_and_conditions.php');
        }
    }
}

// Close the database connection.
$pdo = null;