<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/cashier.php';

// Delete cashier account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cashier_id = (int)$_POST['delete_id'];

    $success = deleteCashier($pdo, $cashier_id);
        
    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Cashier account ID '. $cashier_id .' has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Cashier account ID "' . $cashier_id . '" deleted successfully!', '../../../../admin/cashier-account.php');
    } else {
        redirectWithMessage('data_error', 'Cashier account ID "' . $cashier_id . '" delete failed.', '../../../../admin/cashier-account.php');
    }
}

// Close the database connection.
$pdo = null;