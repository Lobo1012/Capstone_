<?php

declare(strict_types=1);

// Create office name validator.
function officeTypeCreateValidator(object $pdo, string $office_name): string {
    if ($error = validateInputField($office_name)) {
        return $error;
    } elseif ($error = validateofficeType($office_name)) {
        return $error;
    } elseif ($error = validateDuplicate($pdo, $office_name)) {
        return $error;
    }
    return '';
}

// Edit office name validator.
function officeTypeEditValidator(object $pdo, string $office_name, int $id): string {
    if ($error = validateNoChanges($pdo, $office_name, $id)) {
        return $error;
    } elseif ($error = validateofficeType($office_name)) {
        return $error;
    } elseif ($error = validateDuplicate($pdo, $office_name)) {
        return $error;
    }
    return '';
}

// Validate office name empty input field.
function validateInputField(string $office_name): string {
    if (empty($office_name)) {
        return 'Office is required.';
    }
    return '';
}

// Validate office name length.
function validateofficeType(string $office_name): string {
    if (strlen($office_name) < 2) {
        return 'Office is too short.';
    } elseif (strlen($office_name) > 50) {
        return 'Office is too long.';
    }
    return '';
}

// Validate office name duplicate.
function validateDuplicate(object $pdo, string $office_name): string {   
    try {
        $get_query = 'SELECT * FROM offices WHERE office_name = :name;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':name', $office_name, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Office ' . $office_name . ' already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check office name duplicate failed. Error: ' . $e->getMessage());
    }
}

// Validate office name input changes.
function validateNoChanges(object $pdo, string $office_name, int $id): string {
    try {
        $get_query = 'SELECT * FROM offices WHERE office_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $office_name_ = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($office_name_['office_name'] === $office_name) {
            return 'No changes made to office ID ' . $id . '.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate office name data changes failed. Error: ' . $e->getMessage());
    }
}