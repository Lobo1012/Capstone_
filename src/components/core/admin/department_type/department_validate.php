<?php

declare(strict_types=1);

// Create department name validator.
function deptTypeCreateValidator(object $pdo, string $dept_name): string {
    if ($error = validateInputField($dept_name)) {
        return $error;
    } elseif ($error = validateDeptType($dept_name)) {
        return $error;
    } elseif ($error = validateDuplicate($pdo, $dept_name)) {
        return $error;
    }
    return '';
}

// Edit department name validator.
function deptTypeEditValidator(object $pdo, string $dept_name, int $id): string {
    if ($error = validateNoChanges($pdo, $dept_name, $id)) {
        return $error;
    } elseif ($error = validateDeptType($dept_name)) {
        return $error;
    } elseif ($error = validateDuplicate($pdo, $dept_name)) {
        return $error;
    }
    return '';
}

// Validate department name empty input field.
function validateInputField(string $dept_name): string {
    if (empty($dept_name)) {
        return 'Department is required.';
    }
    return '';
}

// Validate department name length.
function validateDeptType(string $dept_name): string {
    if (strlen($dept_name) < 2) {
        return 'Department is too short.';
    } elseif (strlen($dept_name) > 50) {
        return 'Department is too long.';
    }
    return '';
}

// Validate department name duplicate.
function validateDuplicate(object $pdo, string $dept_name): string {   
    try {
        $get_query = 'SELECT * FROM departments WHERE dept_name = :name;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':name', $dept_name, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Department ' . $dept_name . ' already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check department name duplicate failed. Error: ' . $e->getMessage());
    }
}

// Validate department name input changes.
function validateNoChanges(object $pdo, string $dept_name, int $id): string {
    try {
        $get_query = 'SELECT * FROM departments WHERE dept_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $dept_name_ = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dept_name_['dept_name'] === $dept_name) {
            return 'No changes made to department ID ' . $id . '.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate department name data changes failed. Error: ' . $e->getMessage());
    }
}