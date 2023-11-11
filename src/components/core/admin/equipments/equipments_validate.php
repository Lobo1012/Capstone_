<?php

declare(strict_types=1);

// Create equipment validator.
function equipmentCreateValidator(object $pdo, string $equipment, int $price): string {
    if ($error = validateInputFields($equipment, $price)) {
        return $error;
    } elseif ($error = validateEquipmentName($equipment)) {
        return $error;
    } elseif ($error = validatePrice($price)) {
        return $error;
    } elseif ($error = validateCreateDuplicate($pdo, $equipment)) {
        return $error;
    }
    return '';
}

// Edit equipment validator.
function equipmentEditValidator(object $pdo, string $equipment, int $price, int $id): string {
    if ($error = validateNoChanges($pdo, $equipment, $price, $id)) {
        return $error;
    } elseif ($error = validateEquipmentName($equipment)) {
        return $error;
    } elseif ($error = validatePrice($price)) {
        return $error;
    } elseif ($error = validateEditDuplicate($pdo, $equipment, $id)) {
        return $error;
    }
    return '';
}

// Validate equipment fields.
function validateInputFields(string $equipment, int $price): string {
    if (empty($equipment) || $price === 0) {
        return 'All fields are required.';
    }
    return '';
}

// Validate equipment name.
function validateEquipmentName(string $equipment): string {
    if (strlen($equipment) < 2) {
        return 'Equipment name is too short.';
    } elseif (strlen($equipment) > 50) {
        return 'Equipment name is too long.';
    }
    return '';
}

// Validate equipment price.
function validatePrice(int $price): string {
    if (!is_numeric($price)) {
        return 'The price must be a number.';
    } elseif ($price < 0) {
        return 'The price cannot be negative.';
    } elseif (abs($price) < 0.00001) {
        return 'The price cannot be zero.';
    }
    return '';
}

// Validate create equipment name duplicates.
function validateCreateDuplicate(object $pdo, string $equipment): string {   
    try {
        $get_query = 'SELECT * FROM equipments WHERE name = :name;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':name', $equipment, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Equipment ' . $equipment . ' already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check equipment name failed. Error: ' . $e->getMessage());
    }
}

// Validate edit equipment name duplicates.
function validateEditDuplicate(object $pdo, string $equipment, int $id): string {   
    try {
        $get_query = 'SELECT * FROM equipments WHERE name = :name AND equipment_id != :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':name', $equipment, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Equipment ' . $equipment . ' already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check equipment name failed. Error: ' . $e->getMessage());
    }
}

// Validate equipment input changes.
function validateNoChanges(object $pdo, string $equipment, int $price, int $id): string {
    try {
        $get_query = 'SELECT * FROM equipments WHERE equipment_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $equipment_ = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($equipment_['name'] === $equipment && (int)$equipment_['price'] === $price) {
            return 'No changes made to equipment ID ' . $id . '.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate equipment data changes failed. Error: ' . $e->getMessage());
    }
}