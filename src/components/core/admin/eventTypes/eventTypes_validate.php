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
function eventTypeValidate(object $pdo,string $id, string $eventType): string {
    if ($inputs_error = validateeventTypeEmptyFields($eventType)) {
        return $inputs_error;
    } elseif ($eventType_error = checkeventTypeDuplicate($pdo, $id, $eventType)) {
        return $eventType_error;
    }
    return '';
}

/**
 * Validates the input fields for creating a new event type.
 *
 * @param object $pdo A PDO instance.
 * @param string $eventType_name The name of the event type.
 * @return string An error message if validation fails, or an empty string if validation passes.
 */
function eventTypeCreateValidate(object $pdo, string $eventType_name): string {
    // Validate the equipment name.
    if ($inputs_error = validateeventTypeEmptyFields($eventType_name)) {
    return $inputs_error;
    }

    // Check if the equipment name is already in use.
    elseif ($eventType_error = checkCreateeventTypeDuplicate($pdo, $eventType_name)) {
        return $eventType_error;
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
function validateeventTypeEmptyFields(string $eventType): string {
    if (empty($eventType)) {
        return 'Equipment name field is required.';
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
function checkEventTypeDuplicate(object $pdo, string $id, string $eventType): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM eventTypes WHERE eventType_name = :eventType_name;');
        $stmt->bindParam(':eventType_name', $eventType, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'The Equipment name of Id number '.$id.' could not be updated because it is already exist.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check equipment name query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Checks if an event type already exists with the given name.
 *
 * @param object $pdo A PDO instance.
 * @param string $eventType The name of the event type to check.
 * @return string An error message if the event type already exists, or an empty string if the event type does not exist.
 * @throws Exception If the query fails.
 */
function checkCreateeventTypeDuplicate(object $pdo, string $eventType): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM eventTypes WHERE eventType_name = :eventType_name;');
        $stmt->bindParam(':eventType_name', $eventType, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'The Equipment '.$eventType.' is already exist.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check equipment name query failed. Error: ' . $e->getMessage());
    }
}