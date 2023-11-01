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

/**
 * Displays all equipment photos.
 *
 * @param object $pdo A PDO object.
 * @return array An array of equipment photo data.
 *
 * @throws Exception If the equipment photos could not be fetched.
 */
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
function updateEquipment(object $pdo, string $equipment, float $price, array $image, int $id): bool {
    try {
        $pdo->beginTransaction();

        $update_equipment_query = <<<'SQL'
            UPDATE equipments
            SET name = :name, price = :price
            WHERE equipment_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_equipment_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':name', $equipment, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_INT);
        $stmt->execute();

        if ($image !== null) {
            $file_name = $image['name'];
            $file_type = $image['type'];
            $file_size = $image['size'];

            $unique_name = uniqid() . '.' . pathinfo($file_name, PATHINFO_EXTENSION);
            $upload_folder = '../../../../uploads/equipments'; // folder path
            $equipments_folder = $upload_folder . '/' . $id;

            if (!file_exists($equipments_folder)) {
                mkdir($equipments_folder, 0755, true);
            }

            $image_path = $equipments_folder . '/' . $unique_name;

            if (move_uploaded_file($image['tmp_name'], $image_path)) {
                $update_image_query = <<<'SQL'
                    UPDATE equipment_images
                    SET image_file_name = :name, image_file_size = :size, image_content_type = :type
                    WHERE equipment_image_id = :id;
                SQL;

                $stmt = $pdo->prepare($update_image_query);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->bindParam(':name', $unique_name, PDO::PARAM_STR);
                $stmt->bindParam(':size', $file_size, PDO::PARAM_INT);
                $stmt->bindParam(':type', $file_type, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                return false;
            }
        }

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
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
function deleteEquipment(object $pdo, int $id): bool
{
    try {
        $pdo->beginTransaction();

        $delete_equipment_query = <<<'SQL'
            DELETE FROM equipments
            WHERE equipment_id = :id;
        SQL;

        $stmt = $pdo->prepare($delete_equipment_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $delete_equipment_image_query = <<<'SQL'
            DELETE FROM equipment_images
            WHERE equipment_image_id = :id;
        SQL;

        $stmt = $pdo->prepare($delete_equipment_image_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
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