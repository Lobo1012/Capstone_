<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/payment_info_validate.php';
require_once __DIR__ . '/payment_info.php';

// Edit Cashier GCash records handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = 1;
    $gcash_number = $_POST['gcash_number'];
    $gcash_qr_code = $_FILES['gcash_qr_code'];
    
    $error = updateGCashRecordValidator($pdo, $gcash_number, $gcash_qr_code, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/home.php');    
    } else {
        $success =  updateGCashRecord($pdo, $gcash_number, $gcash_qr_code, $id);

        if ($success === true) {
            // History
            $role = 'Cashier';
            $message = 'GCash has been updated by '. $_SESSION['cashier_name'] .'. GCash number: '. $gcash_number .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'GCash updated successfully!', '../../../../cashier/home.php');
        } else {
            redirectWithMessage('data_error', 'GCash update failed!', '../../../../cashier/home.php');
        }
    }
}

// Close the database connection.
$pdo = null;