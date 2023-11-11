<?php

declare(strict_types=1);

// Create department name.
function createDepartmentType(object $pdo, string $dept_name): bool {
    try {
        $insert_query = 'INSERT INTO departments (dept_name) VALUES (:name);';

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':name', $dept_name, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create department name failed. Error: ' . $e->getMessage());
    }
}

// Update department name.
function updateDepartmentType(object $pdo, string $dept_name, int $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE departments 
            SET dept_name = :name 
            WHERE dept_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':name', $dept_name, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update department name failed. Error: ' . $e->getMessage());
    }
}

// Fetch department name.
function displayDepartmentTypes(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM departments;';

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch department name data failed. Error: ' . $e->getMessage());
    }
}

// Delete department name.
function deleteDepartmentType(object $pdo, int $id): bool {
    try {
        $delete_query = 'DELETE FROM departments WHERE dept_id = :id;';

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete department name failed. Error: ' . $e->getMessage());
    }
}

// Fetch department row from the database.
function getDepartmentTypeRow(object $pdo, int $id): string {
    try {
        $get_query = 'SELECT * FROM departments WHERE dept_id = :id';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch department row data failed. Error: ' . $e->getMessage());
    }
}

// Display department name as option.
function displayDepartmentTypeOptions(object $pdo): void {
    foreach (displayDepartmentTypes($pdo) as $department) {
        echo '<option value="' . htmlspecialchars(ucfirst($department['dept_name'])) . '">' . htmlspecialchars(ucfirst($department['dept_name'])) . '</option>';
    }
}

// Displays an HTML table of department name information.
function displayDepartmentTypeTable(object $pdo): void {
    foreach (displayDepartmentTypes($pdo) as $department) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($department['dept_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($department['dept_name']) . '</p></td>';
            echo '<td>
                <button class="btn btn-primary btn-sm editDepartmentbtn" data-id="' . $department['dept_id'] . '" title="Edit"><i class="bi bi-pen-fill"></i></button>
                <button class="btn btn-danger btn-sm deleteDepartmentbtn" data-id="' . $department['dept_id'] . '" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}