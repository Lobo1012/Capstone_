<?php

declare(strict_types=1);

/**
 * Create a new equipment record in the database.
 *
 * @param object $pdo The database connection.
 * @param string $equipment The name of the equipment.
 * @param float $price The price of the equipment.
 * @param array $file The path to the equipment's image.
 *
 * @return bool True if the equipment was successfully created, false otherwise.
 * @throws Exception If there was an error during the database operation.
 */
function createEquipment(object $pdo, string $equipment, float $price, array $image): bool {
    try {
        $pdo->beginTransaction();

        $insert_equipment_query = <<<'SQL'
            INSERT INTO equipments (name, price)
            VALUES (:name, :price);
        SQL;

        $stmt = $pdo->prepare($insert_equipment_query);
        $stmt->bindParam(':name', $equipment, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_INT);
        $stmt->execute();

        $equipment_id = $pdo->lastInsertId();

        $file_name = $image['name'];
        $file_type = $image['type'];
        $file_size = $image['size'];

        $unique_name = uniqid() . '.' . pathinfo($file_name, PATHINFO_EXTENSION);
        $upload_folder = '../../../../uploads/equipments'; // folder path
        $equipments_folder = $upload_folder . '/' . $equipment_id;

        if (!file_exists($equipments_folder)) {
            mkdir($equipments_folder, 0755, true);
        }

        $image_path = $equipments_folder . '/' . $unique_name;

        if (move_uploaded_file($image['tmp_name'], $image_path)) {
            $insert_image_query = <<<'SQL'
                INSERT INTO equipment_images (equipment_image_id, image_file_name, image_file_size, image_content_type)
                VALUES (:id, :name, :size, :type);
            SQL;

            $stmt = $pdo->prepare($insert_image_query);
            $stmt->bindParam(':id', $equipment_id, PDO::PARAM_INT);
            $stmt->bindParam(':name', $unique_name, PDO::PARAM_STR);
            $stmt->bindParam(':size', $file_size, PDO::PARAM_INT);
            $stmt->bindParam(':type', $file_type, PDO::PARAM_STR);
            $stmt->execute();
        } else {
            return false;
        }

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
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

function displayEquipmentPhotos(object $pdo): array {
    try {
        $query = 'SELECT * FROM equipment_images;';
        $stmt = $pdo->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch equipment images query failed. Error: ' . $e->getMessage());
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
function updateEquipment(object $pdo, int $id, string $equipment_name, string $equipment_price): bool {
    try {
        $stmt = $pdo->prepare('UPDATE equipments SET equipment_name = :equipment_name, price = :price WHERE equipment_id = :equipment_id;');
        $stmt->bindParam(':equipment_name', $equipment_name, PDO::PARAM_STR);
        $stmt->bindParam(':equipment_id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':price', $equipment_price, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update equipment query failed. Error: ' . $e->getMessage());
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
function deleteEquipment(object $pdo, string $equipment_id): bool {
    try {
        $query = 'DELETE FROM equipments WHERE equipment_id = :equipment_id;';
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':equipment_id', $equipment_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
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
        echo '<option value="' . htmlspecialchars($equipment['equipment_name']) . '" data-price="' . htmlspecialchars($equipment['price']) . '">' . htmlspecialchars(ucfirst($equipment['equipment_name'])) . '</option>';
    }
}