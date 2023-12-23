<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/booking_validate.php';
require_once __DIR__ . '/booking.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['equipment_id'];
    $selectedEquipments = $_POST['equipments'];
    $serializedEquipments = serializeSelectedEquipments($selectedEquipments); // into string
    
    $error = equipmentValidate($serializedEquipments);

    if ($error > 0) {
        // echo $serializedEquipments;
        redirectWithMessage('data_error', strval($error), '../../../../../department/booking.php');    
    } else {
        $success = updateBookingEquipment($pdo, $id, $serializedEquipments);

        if ($success === true) {
            $department_id = $id;
            $user = getDepartmentName($pdo, $department_id);

            // History
            $role = 'Department';
            $message = 'Department head '. $user .'s booking equipment has been updated.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Booking Equipment has been updated successfully!', '../../../../../department/booking.php');
        } else {
            redirectWithMessage('data_error', 'Booking equipment update failed.', '../../../../../department/booking.php');   
        }
    }
}

// Close the database connection.
$pdo = null;