<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/equipments_validate.php';
require_once __DIR__ . '/equipments.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['equipment-id'];
    $equipment = $_POST['equipment'];
    $price = $_POST['price'];
    $image = $_FILES['image'];

    if ($error = validatePrice($price)) {
        redirectWithMessage('data_error', $error, '../../../../admin/equipments.php');
    }

    if ($error = validateFileUpload($image)) {
        redirectWithMessage('data_error', $error, '../../../../admin/equipments.php');
    }
        
    if ($success =  updateEquipment($pdo, $equipment, $price, $image, $id)) {
        redirectWithMessage('data_success', 'Equipment '.$id.' updated successfully!', '../../../../admin/equipments.php');
    }

    // Close the database connection.
    $pdo = null;
}