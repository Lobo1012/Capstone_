<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/equipments_validate.php';
require_once __DIR__ . '/equipments.php';

// Add equipment handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $equipment = $_POST['equipment'];
    $price = (float)$_POST['price'];
    $image = $_FILES['image'];

    if ($error = validateInputFields($equipment, $price, $image)) {
        redirectWithMessage('data_error', $error, '../../../../admin/equipments.php');
    }

    if ($error = validateEquipmentName($pdo, $equipment)) {
        redirectWithMessage('data_error', $error, '../../../../admin/equipments.php');
    }

    if ($error = validateFileUpload($image)) {
        redirectWithMessage('data_error', $error, '../../../../admin/equipments.php');
    }

    if ($error = validatePrice($price)) {
        redirectWithMessage('data_error', $error, '../../../../admin/equipments.php');
    }
        
    if ($success =  createEquipment($pdo, $equipment, $price, $image)) {
        redirectWithMessage('data_success', 'New equipment '.$equipment.' has been added successfully!', '../../../../admin/equipments.php');
    }

    // Close the database connection.
    $pdo = null;
}