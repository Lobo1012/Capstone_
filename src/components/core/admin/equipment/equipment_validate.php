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
    if ($inputs_error = validateequipmentEmptyFields($equipment)) {
        return $inputs_error;
    } elseif ($equipment_error = checkequipmentDuplicate($pdo, $id, $equipment)) {
        return $equipment_error;
    }
    return '';
}

/**
 * Validate equipment creation by checking for empty fields and duplicate equipment names.
 *
 * @param object $pdo A PDO database connection.
 * @param string $equipment_name The name of the equipment to be created.
 *
 * @return string Returns an error message if validation fails, or an empty string if successful.
 */
function equipmentCreateValidate(object $pdo, string $equipment_name): string {
    // Validate the equipment name.
    if ($inputs_error = validateequipmentEmptyFields($equipment_name)) {
        return $inputs_error;
    }

    // Check if the equipment name is already in use.
    elseif ($equipment_error = checkCreateequipmentDuplicate($pdo, $equipment_name)) {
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
function validateequipmentEmptyFields(string $equipment): string {
    if (empty($equipment)) {
        return 'Fill the equipment name field!';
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
        $stmt = $pdo->prepare('SELECT * FROM equipments WHERE equipment_name = :equipment_name;');
        $stmt->bindParam(':equipment_name', $equipment, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'The equipment name of Id number '.$id.' could not be updated because it is already exist.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check equipment Name Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Check if an equipment with a given name already exists in the database.
 *
 * @param object $pdo A PDO database connection.
 * @param string $equipment The name of the equipment to check for duplicates.
 *
 * @return string Returns a message if the equipment already exists, otherwise an empty string.
 *
 * @throws Exception If there's an issue with the database query.
 */
function checkCreateequipmentDuplicate(object $pdo, string $equipment): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM equipments WHERE equipment_name = :equipment_name;');
        $stmt->bindParam(':equipment_name', $equipment, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'The equipment '.$equipment.' is already exist.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check equipment Name Query Failed. Error: ' . $e->getMessage());
    }
}