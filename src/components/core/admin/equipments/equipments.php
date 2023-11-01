<?php

declare(strict_types=1);

/**
 * Create a new equipment record in the database.
 *
 * @param object $pdo The database connection.
 * @param string $equipment The name of the equipment.
 * @param float $price The price of the equipment.
 *
 * @return bool True if the equipment was successfully created, false otherwise.
 * @throws Exception If there was an error during the database operation.
 */
function createEquipment(object $pdo, string $equipment, float $price): bool {
    try {
        $insert_equipment_query = <<<'SQL'
            INSERT INTO equipments (name, price)
            VALUES (:name, :price);
        SQL;

        $stmt = $pdo->prepare($insert_equipment_query);
        $stmt->bindParam(':name', $equipment, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_INT);
        $stmt->execute();
        return true;
    } catch (Exception $e) {
        throw new Exception('Create equipment query failed. Error: ' . $e->getMessage());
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
        throw new Exception('Fetch equipment query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Creates a new piece of equipment.
 *
 * @param object $pdo A PDO object.
 * @param string $equipment The name of the equipment.
 * @param float $price The price of the equipment.
 * @param array $image An array of image data.
 * @param int $equipment_id The ID of the equipment to update.
 * @return bool True if the equipment was created successfully, false otherwise.
 *
 * @throws Exception If the equipment could not be created.
 */
function updateEquipment(object $pdo, string $equipment, float $price, int $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE equipments
            SET name = :name, price = :price
            WHERE equipment_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':name', $equipment, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_INT);
        $stmt->execute();
        return true;
    } catch (Exception $e) {
        throw new Exception('Update equipment query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Deletes an equipment record from the database.
 *
 * @param object $pdo The database connection.
 * @param int $id The ID of the equipment to delete.
 *
 * @return bool True if the equipment was successfully deleted, false otherwise.
 * @throws Exception If there was an error during the database operation.
 */
function deleteEquipment(object $pdo, int $id): bool {
    try {
        $delete_query = <<<'SQL'
            DELETE FROM equipments
            WHERE equipment_id = :id;
        SQL;

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return true;
    } catch (Exception $e) {
        throw new Exception('Delete equipment query failed. Error: ' . $e->getMessage());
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
    $equipments = displayEquipmentNames($pdo);

    foreach ($equipments as $equipment) {
        echo '<option value="' . htmlspecialchars($equipment['name']) . '" data-price="' . htmlspecialchars($equipment['price']) . '">' . htmlspecialchars(ucfirst($equipment['name'])) . '</option>';
    }
}