<?php

declare(strict_types=1);

/**
 * Create a Equipment name.
 * 
 * @param object $pdo The database connection.
 * @param string $equipment The Equipment name input.
 *
 * @return bool Returns true if the Equipment name creation is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function creatEquipment(object $pdo, string $equipment): bool {
    try {
        $stmt = $pdo->prepare('INSERT INTO equipments (equipment) VALUES (:equipment);');
        $stmt->bindParam(':equipment', $equipment, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create Equipment Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Fetch Equipment names.
 *
 * @param object $pdo The database connection.
 * 
 * @return array Returns the Equipment names if the Equipment fetch is successful, otherwise 0.
 * @throws Exception If there was an error querying the database.
 */
function displayEquipments(object $pdo): array {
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
 * Update a Equipment name.
 * 
 * @param object $pdo The database connection.
 * @param int $id The Equipment ID.
 * @param string $equipment The Equipment name input.
 *
 * @return bool Returns true if the Equipment name update is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function updateEquipment(object $pdo, int $equipment_id, string $equipment): bool {
    try {
        $stmt = $pdo->prepare('UPDATE equipments SET equipment = :equipment WHERE equipment_id = :equipment_id;');
        $stmt->bindParam(':equipment', $equipment, PDO::PARAM_STR);
        $stmt->bindParam(':equipment_id', $equipment_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $_SESSION['Equipment-success-msg'] =  'The name of Equipment number '.$id.'  has been updated successfully.';
            return true;
        }

        return false;
    } catch (Exception $e) {
        throw new Exception('Update Equipment Query Failed. Error: ' . $e->getMessage());
    }
}


/**
 * Delete the Equipment name.
 *
 * @param object $pdo The database connection.
 * @param int $Equipment_id The Equipment ID.
 * 
 * @return string Returns true if the Equipment is deleted successfully, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function deleteEquipment(object $pdo, string $equipment_id): bool {
    try {
        $query = 'DELETE FROM equipments WHERE id = :equipment_id;';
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
 * Delete the Equipment name.
 *
 * @param object $pdo The database connection.
 * 
 * @return void.
 */
function displayEquipmentOptions(object $pdo): void {
    foreach (displayEquipments($pdo) as $equipments) {
        echo '<option value=\'' . htmlspecialchars(ucfirst($equipments['equipment'])) . '\'>' . htmlspecialchars(ucfirst($equipments['equipment'])) . '</option>';
    } 
}