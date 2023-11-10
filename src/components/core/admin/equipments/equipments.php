<?php

declare(strict_types=1);

// Create equipment.
function createEquipment(object $pdo, string $equipment, int $price): bool {
    try {
        $insert_query = 'INSERT INTO equipments (name, price) VALUES (:name, :price);';

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':name', $equipment, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create equipment failed. Error: ' . $e->getMessage());
    }
}

// Update equipment.
function updateEquipment(object $pdo, string $equipment, int $price, int $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE equipments 
            SET name = :name, price = :price 
            WHERE equipment_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':name', $equipment, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update equipment failed. Error: ' . $e->getMessage());
    }
}

// Fetch equipments.
function displayEquipments(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM equipments;';

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch equipments data failed. Error: ' . $e->getMessage());
    }
}

// Delete equipments.
function deleteEquipment(object $pdo, int $id): bool {
    try {
        $get_query = 'DELETE FROM equipments WHERE equipment_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete equipments failed. Error: ' . $e->getMessage());
    }
}

// Fetch equipment row from the database.
function getEquipmentRow(object $pdo, int $id): string {
    try {
        $get_query = 'SELECT * FROM equipments WHERE equipment_id = :id';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch equipment row data failed. Error: ' . $e->getMessage());
    }
}

// Display equipment option.
function displayEquipmentOptions(object $pdo): void {
    foreach (displayEquipments($pdo) as $equipment) {
        echo '<option value="' . 
            htmlspecialchars(ucfirst($equipment['name'])) . '" data-price="' . 
            htmlspecialchars($equipment['price']) . '">' . 
            htmlspecialchars(ucfirst($equipment['name'])) . 
        '</option>';
    }
}

// Displays an HTML table of equipment information.
function displayEquipmentsTable(object $pdo): void {
    foreach (displayEquipments($pdo) as $equipment) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($equipment['equipment_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($equipment['name']) . '</p></td>';
            echo '<td><p class="small">₱' . htmlspecialchars(number_format((float)$equipment['price'], 2, '.', ',')) . '</p></td>';
            echo '<td>
                <button class="btn btn-primary btn-sm editEquipmentbtn" data-id="' . $equipment['equipment_id'] . '" title="Edit"><i class="bi bi-pen-fill"></i></button>
                <button class="btn btn-danger btn-sm deleteEquipmentbtn" data-id="' . $equipment['equipment_id'] .'" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}