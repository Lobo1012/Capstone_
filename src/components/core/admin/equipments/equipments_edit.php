<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/equipments_validate.php';
require_once __DIR__ . '/equipments.php';

// Edit equipment handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['equipment-id'];
    $equipment = $_POST['equipment'];
    $price = (int)$_POST['price'];

    $error = equipmentEditValidator($pdo, $equipment, $price, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/equipments.php');
    } else {
        $success = updateEquipment($pdo, $equipment, $price, $id);
            
        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Equipment ID '. $id .' has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Equipment ID ' . $id . ' updated successfully!', '../../../../admin/equipments.php');
        } else {
            redirectWithMessage('data_error', 'Equipment ID ' . $id . ' update failed.', '../../../../admin/equipments.php');
        }
    }
}

// Close the database connection.
$pdo = null;