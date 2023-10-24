<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/event_type_validate.php';
require_once __DIR__ . '/event_type.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['eventType_id'];
    $eventType = $_POST['eventType'];
    
    // Validate equipment input and check for editequipment errors.
    $error = eventTypeValidate($pdo, $id, $eventType);

    if ($error > 0) {
        // Redirect to the equipment page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/event-types.php');
                
    } else {
        try {
            // Attempt to update the equipment name if validation passes.
            $success = updateEventType($pdo, $id, $eventType);

            if ($success === true) {
                // Redirect to the manage equipment page after successful edit the equipment.
                redirectWithMessage('data_success', ' Equipment number "'.$id.'" has been updated successfully.', '../../../../admin/event-types.php');
                
            }
        } catch(Exception $e) {
            // throw and error message if editEquipment fails.
            throw new Exception('Update Equipment Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}