<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/terms_validate.php';
require_once __DIR__ . '/terms.php';

// Delete customer terms and conditions handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];

    $success = deleteCustomerTerms($pdo, $id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Customer terms and conditions has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Customer terms and conditions deleted successfully!', '../../../../admin/terms_and_conditions.php');
    } else {
        redirectWithMessage('data_error', 'Customer terms and conditions delete failed.', '../../../../admin/terms_and_conditions.php');
    }
}

// Close the database connection.
$pdo = null;