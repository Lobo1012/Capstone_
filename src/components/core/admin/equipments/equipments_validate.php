<?php

declare(strict_types=1);

/**
 * Validate input fields.
 * 
 * @param string $equipment_name The equipment name input.
 *
 * @return string An error message if there is an empty inputs, otherwise empty string.
 */
function validateInputFields(string $equipment, float $price, array $image): string {
    if (empty($equipment) || $price === 0 || empty($image) || $image['error'] === UPLOAD_ERR_NO_FILE) {
      return 'All fields are required.';
    }
    return '';
}  

/**
 * Validate the equipment name if it is not already exist in the database.
 *
 * @param object $pdo The database connection.
 * @param string $equipment_name The equipment name input.
 * 
 * @return string An error message if the equipment name is already exist, otherwise empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateCreateEquipmentName(object $pdo, string $equipment): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM equipments WHERE name = :name AND name != :name;');
        $stmt->bindParam(':name', $equipment, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Equipment ' . $equipment . ' add failed: already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check equipment name query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Validate the edit equipment name 
 *
 * @param object $pdo The database connection.
 * @param string $equipment_name The equipment name input.
 * 
 * @return string An error message if the equipment name is already exist, otherwise empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateUpdateEquipmentName(object $pdo, string $equipment): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM equipments WHERE name = :name AND name != :name;');
        $stmt->bindParam(':name', $equipment, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Equipment ' . $equipment . ' update failed: already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check equipment name query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Validates the price.
 * 
 * @param float $price The price to validate.
 * 
 * @return string An error message if the price is invalid, or an empty string if the price is valid.
 */
function validatePrice(float $price): string {
    if (!is_numeric($price)) {
        return 'The price must be a number.';
    } elseif ($price < 0) {
        return 'The price cannot be negative.';
    }
    return '';
}

/**
 * Validate a file upload to ensure it's an allowed image type and within size limits.
 *
 * @param array $image The file data from the uploaded file ($_FILES)
 * @return string An error message or an empty string if the file is valid.
 */
function validateFileUpload(array $image): string {
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $maxSize = 1 * 1024 * 1024; // 1MB

    $imageType = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));

    if (!in_array($imageType, $allowedExtensions)) {
        return 'Invalid image type. Allowed: jpg, jpeg, png, gif.';
    } elseif ($image['size'] > $maxSize) {
        return 'Image is too large. Maximum 1MB.';
    }
    return '';
}