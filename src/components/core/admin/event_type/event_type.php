<?php

declare(strict_types=1);

/**
 * Create a equipment name.
 * 
 * @param object $pdo The database connection.
 * @param string $name The equipment name input.
 *
 * @return bool Returns true if the equipment name creation is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function createEventTypeName(object $pdo, string $event_type_name): bool {
    try {
        $stmt = $pdo->prepare('INSERT INTO event_types (event_type_name) VALUES (:event_type_name);');
        $stmt->bindParam(':event_type_name', $event_type_name, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create Equipment Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Fetch equipment names.
 *
 * @param object $pdo The database connection.
 * 
 * @return array Returns the equipment names if the equipment fetch is successful, otherwise 0.
 * @throws Exception If there was an error querying the database.
 */
function displayEventTypeNames(object $pdo): array {
    try {
        $query = 'SELECT * FROM event_types;';
        $stmt = $pdo->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch Equipment Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Update a equipment name.
 * 
 * @param object $pdo The database connection.
 * @param int $id The equipment ID.
 * @param string $equipment_name The equipment name input.
 *
 * @return bool Returns true if the equipment name update is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function updateEventType(object $pdo, int $id, string $event_type_name): bool {
    try {
        $stmt = $pdo->prepare('UPDATE event_types SET event_type_name = :event_type_name WHERE event_type_id = :event_type_id;');
        $stmt->bindParam(':event_type_name', $event_type_name, PDO::PARAM_STR);
<<<<<<< HEAD
        $stmt->bindParam(':eventType_id', $id, PDO::PARAM_INT);
=======
        $stmt->bindParam(':event_type_id', $id, PDO::PARAM_INT);
>>>>>>> 6456be3843f9c08a9608c35e2c32a3d50cf8ce6e

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update Equipment Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Delete the equipment name.
 *
 * @param object $pdo The database connection.
 * @param int $id The equipment ID.
 * 
 * @return string Returns true if the equipment is deleted successfully, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function deleteEventTypeName(object $pdo, string $event_type_id): bool {
    try {
        $query = 'DELETE FROM event_types WHERE event_type_id = :event_type_id;';
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':event_type_id', $event_type_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
<<<<<<< HEAD
            $_SESSION['eventType-success-msg'] =  'The Equipment number '.$event_type_id.' has been deleted successfully.';
=======
>>>>>>> 6456be3843f9c08a9608c35e2c32a3d50cf8ce6e
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete Equipment Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Delete the equipment name.
 *
 * @param object $pdo The database connection.
 * 
 * @return void.
 */
function displayOptions(object $pdo): void {
    foreach (displayEventTypeNames($pdo) as $eventType) {
        echo '<option value=\'' . htmlspecialchars(ucfirst($eventType['event_type_name'])) . '\'>' . htmlspecialchars(ucfirst($eventType['event_type_name'])) . '</option>';
    } 
}

/**
 * Retrieve an event type's data by their ID and return it as a JSON response.
 *
 * @param object $pdo A PDO database connection.
 * @param int $id The ID of the event type to retrieve.
 *
 * @return string A JSON-encoded response containing the event type's data or an error message.
 */
function getEventTypeByIdAndReturnJson(object $pdo, int $id): string {
    try {
        $query = 'SELECT * FROM event_types WHERE event_type_id = :event_type_id;';
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':event_type_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Event type not found!');
        }

        return json_encode($row);
    } catch (Exception $e) {
        return json_encode([
            'error' => $e->getMessage()
        ]);
    }
}