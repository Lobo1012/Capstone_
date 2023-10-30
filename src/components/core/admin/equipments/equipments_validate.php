<?php

declare(strict_types=1);

/**
 * Validate all equipment inputs.
 * 
 * @param object $pdo The database connection.
 * @param string $equipment The equipment name input.
 *
 * @return string An error messages for the methods, otherwise empty string.
 */
function equipmentValidate(object $pdo,string $id, string $equipment): string {
    if ($inputs_error = validateEquipmentEmptyFields($equipment)) {
        return $inputs_error;
    } elseif ($equipment_error = checkEquipmentDuplicate($pdo, $id, $equipment)) {
        return $equipment_error;
    }
    return '';
}

/**
 * Validate equipment creation inputs and check for duplicates.
 *
 * @param PDO $pdo Database connection.
 * @param string $equipment_name Name of the equipment to be validated.
 *
 * @return string An error message if validation fails, an empty string otherwise.
 */
function equipmentCreateValidate(object $pdo, string $equipment_name): string {
    // Validate the equipment name.
    if ($inputs_error = validateEquipmentEmptyFields($equipment_name)) {
        return $inputs_error;
    }

    // Check if the equipment name is already in use.
    elseif ($equipment_error = checkCreateEquipmentDuplicate($pdo, $equipment_name)) {
        return $equipment_error;
    }
    return '';
}

/**
 * Validate input fields.
 * 
 * @param string $equipment_name The equipment name input.
 *
 * @return string An error message if there is an empty inputs, otherwise empty string.
 */
function validateEquipmentEmptyFields(string $equipment): string {
    if (empty($equipment)) {
        return 'Equipment field is required.';
    }
    return '';
}

/**
 * Validate the equipment name if it is not already exist in the database.
 *
 * @param object $pdo The database connection.
 * @param string $equipment_name The equipment name input.
 * 
 * @return string An error message if the equipment name is already exist, otherwise empty string.
 * @throws Exception If there was an error querying the database.
 */
function checkEquipmentDuplicate(object $pdo, string $id, string $equipment): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM equipments WHERE equipment_name = :equipment_name AND equipment_name != :equipment_name;');
        $stmt->bindParam(':equipment_name', $equipment, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Equipment ID ' . $id . ' update failed: already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check equipment name query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Check for duplicate equipment names in the database.
 *
 * @param PDO $pdo The PDO database connection.
 * @param string $equipment The equipment name to check for duplicates.
 *
 * @return string An error message if a duplicate is found, an empty string otherwise.
 *
 * @throws Exception If there's an error in the database query.
 */
function checkCreateEquipmentDuplicate(object $pdo, string $equipment): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM equipments WHERE equipment_name = :equipment_name;');
        $stmt->bindParam(':equipment_name', $equipment, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Equipment ' . $equipment . ' is already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check equipment name query failed. Error: ' . $e->getMessage());
    }
}