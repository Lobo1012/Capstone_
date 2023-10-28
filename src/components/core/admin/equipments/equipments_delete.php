<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/equipments.php';

// Delete equipment name handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the user id from the form.
    $equipment_id = $_POST['delete_id'];

    try {
        // Delete the equipment name.
        $success = deleteEquipmentName($pdo, $equipment_id);

        if ($success === true) {
            redirectWithMessage('data_success', ' Equipment number "'.$equipment_id.'" has been deleted successfully.', '../../../../admin/equipments.php');
        }
    } catch(Exception $e) {
        // throw and error message if equipment deletion fails.
        throw new Exception('Delete equipment failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}