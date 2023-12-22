<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/customer.php';

// Delete customer account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = (int)$_POST['delete-id'];

    $success = deleteCustomer($pdo, $customer_id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Customer account ID '. $customer_id .' has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Customer account ID "' . $user_id . '" deleted successfully!', '../../../../admin/customer-account.php');
    } else {
        redirectWithMessage('data_error', 'Customer account ID "' . $user_id . '" delete failed.', '../../../../admin/customer-account.php');
    }
}

// Close the database connection.
$pdo = null;