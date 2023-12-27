<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/equipments.php';

// Delete equipment handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['delete-id'];

    // Delete the equipment name.
    $success = deleteEquipment($pdo, $id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Equipment ID '. $id .' has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);
        
        redirectWithMessage('data_success', 'Equipment ID "' . $id . '" deleted successfully!', '../../../../admin/equipments.php');
    }
}

// Close the database connection.
$pdo = null;