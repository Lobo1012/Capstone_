<?php

declare(strict_types=1);

/**
 * Create a EventType name.
 * 
 * @param object $pdo The database connection.
 * @param string $event_type The EventType name input.
 *
 * @return bool Returns true if the EventType name creation is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function creatEventType(object $pdo, string $event_type): bool {
    try {
        $stmt = $pdo->prepare('INSERT INTO event_types (event_type) VALUES (:event_type);');
        $stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create EventType Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Fetch EventType names.
 *
 * @param object $pdo The database connection.
 * 
 * @return array Returns the EventType names if the EventType fetch is successful, otherwise 0.
 * @throws Exception If there was an error querying the database.
 */
function displayEventTypes(object $pdo): array {
    try {
        $query = 'SELECT * FROM event_types;';
        $stmt = $pdo->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch EventType Query Failed. Error: ' . $e->getMessage());
    }
}


/**
 * Update a EventType name.
 * 
 * @param object $pdo The database connection.
 * @param int $id The EventType ID.
 * @param string $event_type The EventType name input.
 *
 * @return bool Returns true if the EventType name update is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function updateEventType(object $pdo, int $id, string $event_type): bool {
    try {
        $stmt = $pdo->prepare('UPDATE event_types SET event_type = :event_type WHERE id = :id;');
        $stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $_SESSION['EventType-success-msg'] =  'The name of EventType number '.$id.'  has been updated successfully.';
            return true;
        }

        return false;
    } catch (Exception $e) {
        throw new Exception('Update EventType Query Failed. Error: ' . $e->getMessage());
    }
}


/**
 * Delete the EventType name.
 *
 * @param object $pdo The database connection.
 * @param int $EventType_id The EventType ID.
 * 
 * @return string Returns true if the EventType is deleted successfully, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function deleteEventType(object $pdo, string $EventType_id): bool {
    try {
        $query = 'DELETE FROM event_types WHERE id = :EventType_id;';
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':EventType_id', $EventType_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $_SESSION['EventType-success-msg'] =  'The EventType number '.$EventType_id.' has been deleted successfully.';
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete EventType Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Delete the EventType name.
 *
 * @param object $pdo The database connection.
 * 
 * @return void.
 */
function displayEventTypesOptions(object $pdo): void {
    foreach (displayEventTypes($pdo) as $event_types) {
        echo '<option value=\'' . htmlspecialchars(ucfirst($event_types['eventType'])) . '\'>' . htmlspecialchars(ucfirst($event_types['eventType'])) . '</option>';
    } 
}