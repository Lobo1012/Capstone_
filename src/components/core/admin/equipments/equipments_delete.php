<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/equipments.php';

// Delete equipment handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['delete-id'];

    try {
        // Delete the equipment name.
        $success = deleteEquipment($pdo, $id);

        if ($success === true) {
            redirectWithMessage('data_success', 'Equipment ID "' . $id . '" deleted successfully!', '../../../../admin/equipments.php');
        }
    } catch(Exception $e) {

        throw new Exception('Delete equipment failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}