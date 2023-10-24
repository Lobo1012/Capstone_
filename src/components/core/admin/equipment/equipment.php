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
function createEquipmentName(object $pdo, string $equipment_name): bool {
    try {
        $stmt = $pdo->prepare('INSERT INTO equipments (equipment_name) VALUES (:equipment_name);');
        $stmt->bindParam(':equipment_name', $equipment_name, PDO::PARAM_STR);
        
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
function displayEquipmentNames(object $pdo): array {
    try {
        $query = 'SELECT * FROM equipments;';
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
function updateEquipment(object $pdo, int $id, string $equipment_name): bool {
    try {
        $stmt = $pdo->prepare('UPDATE equipments SET equipment_name = :equipment_name WHERE equipment_id = :equipment_id;');
        $stmt->bindParam(':equipment_name', $equipment_name, PDO::PARAM_STR);
        $stmt->bindParam(':equipment_id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $_SESSION['equipment-success-msg'] =  'The name of Equipment number '.$id.'  has been updated successfully.';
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
function deleteEquipmentName(object $pdo, string $equipment_id): bool {
    try {
        $query = 'DELETE FROM equipments WHERE equipment_id = :equipment_id;';
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':equipment_id', $equipment_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $_SESSION['equipment-success-msg'] =  'The Equipment number '.$equipment_id.' has been deleted successfully.';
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
function displayEquipmentOptions(object $pdo): void {
    foreach (displayEquipmentNames($pdo) as $equipment) {
        echo '<option value=\'' . htmlspecialchars(ucfirst($equipment['equipment_name'])) . '\'>' . htmlspecialchars(ucfirst($equipment['equipment_name'])) . '</option>';
    } 
}

/**
 * Retrieve an equipment's data by their ID and return it as a JSON response.
 *
 * @param object $pdo A PDO database connection.
 * @param int $id The ID of the equipment to retrieve.
 *
 * @return string A JSON-encoded response containing the equipment's data or an error message.
 */
function getEquipmentByIdAndReturnJson(object $pdo, int $id): string {
    try {
        $query = 'SELECT * FROM equipments WHERE equipment_id = :equipment_id;';
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':equipment_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Equipment not found!');
        }

        return json_encode($row);
    } catch (Exception $e) {
        return json_encode([
            'error' => $e->getMessage()
        ]);
    }
}