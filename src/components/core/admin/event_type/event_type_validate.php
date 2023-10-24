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
 * Validate event type creation by checking for empty fields and duplicate event type names.
 *
 * @param object $pdo A PDO database connection.
 * @param string $event_type_name The name of the event type to be created.
 *
 * @return string Returns an error message if validation fails, or an empty string if successful.
 */
function eventTypeCreateValidate(object $pdo, string $event_type_name): string {
    // Validate the equipment name.
    if ($inputs_error = validateeventTypeEmptyFields($event_type_name)) {
    return $inputs_error;
    }

    // Check if the equipment name is already in use.
    elseif ($eventType_error = checkCreateEventTypeDuplicate($pdo, $event_type_name)) {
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
function checkEventTypeDuplicate(object $pdo, string $id, string $eventType): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM event_types WHERE event_type_name = :event_type_name;');
        $stmt->bindParam(':event_type_name', $eventType, PDO::PARAM_STR);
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
 * Check if an event type with a given name already exists in the database.
 *
 * @param object $pdo A PDO database connection.
 * @param string $eventType The name of the event type to check for duplicates.
 *
 * @return string Returns a message if the event type already exists, otherwise an empty string.
 *
 * @throws Exception If there's an issue with the database query.
 */
function checkCreateEventTypeDuplicate(object $pdo, string $eventType): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM event_types WHERE event_type_name = :event_type_name;');
        $stmt->bindParam(':event_type_name', $eventType, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'The equipment '.$eventType.' is already exist.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check equipment Name Query Failed. Error: ' . $e->getMessage());
    }
}