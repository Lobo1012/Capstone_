<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/equipments_validate.php';
require_once __DIR__ . '/equipments.php';

// Add equipment handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $equipment = $_POST['equipment'];
    $price = (int)$_POST['price'];

    $error = equipmentCreateValidator($pdo, $equipment, $price);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/equipments.php');
    } else {
        $success = createEquipment($pdo, $equipment, $price);
            
        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Equipment '. $equipment .' has been created by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'New equipment created successfully!', '../../../../admin/equipments.php');
        } else {
            redirectWithMessage('data_error', 'Create equipment failed.', '../../../../admin/equipments.php');
        }
    }
}

// Close the database connection.
$pdo = null;