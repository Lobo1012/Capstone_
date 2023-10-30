<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/equipments_validate.php';
require_once __DIR__ . '/equipments.php';

// Register equipment form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $equipment = $_POST['equipment'];
    $equipment_price = $_POST['price'];
    // Validate equipment input and check for venue creation errors.
    $error = equipmentCreateValidate($pdo, $equipment);

    if ($error > 0) {
        // Redirect to the equipment creation page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/equipments.php');
    } else {
        try {
            // Attempt to add the equipment if validation passes.
            $success = createEquipmentName($pdo, $equipment,$equipment_price);
            
            if ($success === true) {
                // Redirect to the manage equipment page after successful equipment creation.
                redirectWithMessage('data_success', 'New equipment named "'.$equipment.'" has been created successfully!', '../../../../admin/equipments.php');
            }
        } catch(Exception $e) {
            // throw and error message if equipment creation fails.
            throw new Exception('Create equipment failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}