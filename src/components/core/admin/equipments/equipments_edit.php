<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/equipments_validate.php';
require_once __DIR__ . '/equipments.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['equipment_id'];
    $equipment_name = $_POST['equipment_name'];
    
    // Validate equipment input and check for editequipment errors.
    $error = equipmentValidate($pdo, $id, $equipment);

    if ($error > 0) {
        // Redirect to the equipment page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/manage_equipment.php');
                
    } else {
        try {
            // Attempt to update the equipment name if validation passes.
            $success = updateEquipment($pdo, $id, $equipment_name);

            if ($success === true) {
                // Redirect to the manage equipment page after successful edit the equipment.
                redirectWithMessage('data_success', ' Equipment number "'.$id.'" has been updated successfully.', '../../../../admin/equipments.php');
                
            }
        } catch(Exception $e) {
            // throw and error message if editEquipment fails.
            throw new Exception('Update Equipment Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}