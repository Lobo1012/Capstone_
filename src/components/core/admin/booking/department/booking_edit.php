<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/booking.php';

function equipmentValidate($pdo, $id, $serializedEquipments) {
    // Deserialize the equipment input data.
    $equipments = $serializedEquipments;

    // Return an error message if the equipment input is empty.
    if (empty($equipments)) {
        return 'Equipment input is empty.';
    }

    // Return an empty string indicating that the equipment input is not empty.
    return '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['equipment_id'];
    $selectedEquipments = $_POST['equipments'];
    // Serialize the selected equipments into a string.
    $serializedEquipments = serializeSelectedEquipments($selectedEquipments);
    
    // Validate equipment input and check for editequipment errors.
    $error = equipmentValidate($pdo, $id, $serializedEquipments);

    if ($error > 0) {
        // Redirect to the equipment page with an error message.
        echo $serializedEquipments;
        // redirectWithMessage('data_error', strval($error), '../../../../../department/booking.php');
                
    } else {
        try {
            // Attempt to update the equipment name if validation passes.
            $success = updateBookingEquipment($pdo, $id, $serializedEquipments);

            if ($success === true) {
                // Redirect to the manage equipment page after successful edit the equipment.
                redirectWithMessage('data_success', 'Booking Equipment has been updated successfully!', '../../../../../department/booking.php');
                
            }
        } catch(Exception $e) {
            // throw and error message if editEquipment fails.
            throw new Exception('Update equipment failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}



