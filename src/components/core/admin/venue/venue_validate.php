<?php

declare(strict_types=1);

/**
 * Validate input fields.
 * 
 * @param string $venue_name The venue name input.
 *
 * @return string An error message if there is an empty inputs, otherwise empty string.
 */
function validateFields(string $venue, float $price): string {
    if (empty($venue) || $price === 0) {
        return 'All fields are required.';
    }
    return '';
}

/**
 * Validate the venue name if it is not already exist in the database.
 *
 * @param object $pdo The database connection.
 * @param string $venue_name The venue name input.
 * 
 * @return string An error message if the venue name is already exist, otherwise empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateUpdateVenue(object $pdo, string $venue): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM venues WHERE venue_name = :venue_name AND venue_name != :venue_name;');
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Venue "' . $venue . '" update failed: already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check venue name query failed. Error: ' . $e->getMessage());
    }
}

function validateCreateVenue(object $pdo, string $venue): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM venues WHERE venue_name = :venue_name AND venue_name != :venue_name;');
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Venue "' . $venue . '" update failed: already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check venue name query failed. Error: ' . $e->getMessage());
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
    } elseif (abs($price) < 0.00001) {
        return 'The price cannot be zero.';
    }
    return '';
}