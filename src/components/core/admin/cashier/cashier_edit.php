<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';
require_once __DIR__ . '/cashier.php';
require_once __DIR__ . '/cashier_validate.php';

// Edit cashier account handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cashier_id = (int)$_POST['id'];
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['contact'];

    $error = editCashierValidator($pdo, $firstname, $lastname, $email, $phone, $cashier_id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/cashier-account.php');
    } else {
        $success = updateCashier($pdo, $firstname, $lastname, $email, $phone, $cashier_id);
        
        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Cashier account ID '. $cashier_id .' has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Cashier account ID "' . $cashier_id . '" updated successfully!', '../../../../admin/cashier-account.php');
        } else {
            redirectWithMessage('data_error', 'Cashier account ID "' . $cashier_id . '" update failed.', '../../../../admin/cashier-account.php');
        }
    }
}

// Close the database connection.
$pdo = null;