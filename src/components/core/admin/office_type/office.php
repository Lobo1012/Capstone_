<?php

declare(strict_types=1);

// Create office name.
function createOfficeType(object $pdo, string $office_name): bool {
    try {
        $insert_query = 'INSERT INTO offices (office_name) VALUES (:name);';

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':name', $office_name, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create office name failed. Error: ' . $e->getMessage());
    }
}

// Update office name.
function updateOfficeType(object $pdo, string $office_name, int $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE offices 
            SET office_name = :name 
            WHERE office_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':name', $office_name, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update office name failed. Error: ' . $e->getMessage());
    }
}

// Fetch office name.
function displayOfficeTypes(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM offices;';

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch office name data failed. Error: ' . $e->getMessage());
    }
}

// Delete office name.
function deleteOfficeType(object $pdo, int $id): bool {
    try {
        $delete_query = 'DELETE FROM offices WHERE office_id = :id;';

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete office name failed. Error: ' . $e->getMessage());
    }
}

// Fetch office row from the database.
function getOfficeTypeRow(object $pdo, int $id): string {
    try {
        $get_query = 'SELECT * FROM offices WHERE office_id = :id';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch office row data failed. Error: ' . $e->getMessage());
    }
}

// Display office name as option.
function displayOfficeTypeOptions(object $pdo): void {
    foreach (displayOfficeTypes($pdo) as $office) {
        echo '<option value="' . htmlspecialchars(ucfirst($office['office_name'])) . '">' . htmlspecialchars(ucfirst($office['office_name'])) . '</option>';
    }
}

// Displays an HTML table of office name information.
function displayOfficeTypeTable(object $pdo): void {
    foreach (displayOfficeTypes($pdo) as $office) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($office['office_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($office['office_name']) . '</p></td>';
            echo '<td>
                <button class="btn btn-primary btn-sm editOfficebtn" data-id="' . $office['office_id'] . '" title="Edit"><i class="bi bi-pen-fill"></i></button>
                <button class="btn btn-danger btn-sm deleteOfficebtn" data-id="' . $office['office_id'] . '" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}