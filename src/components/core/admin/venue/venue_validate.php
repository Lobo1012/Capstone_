<?php

declare(strict_types=1);

/**
 * Validate all venue inputs.
 * 
 * @param object $pdo The database connection.
 * @param string $venue The venue name input.
 *
 * @return string An error messages for the methods, otherwise empty string.
 */
function venueValidate(object $pdo, string $id, string $venue): string {
    if ($inputs_error = validateVenueEmptyFields($venue)) {
        return $inputs_error;
    } elseif ($venue_error = checkVenueDuplicate($pdo, $id, $venue)) {
        return $venue_error;
    }
    return '';
}

/**
 * Validate venue creation.
 * 
 * @param object $pdo The database connection.
 * @param string $venue The venue name input.
 *
 * @return string An error messages for the methods, otherwise empty string.
 */
function venueCreateValidate(object $pdo, string $venue_name): string {
    if ($inputs_error = validateVenueEmptyFields($venue_name)) {
        return $inputs_error;
    } elseif ($venue_error = checkCreateVenueDuplicate($pdo, $venue_name)) {
        return $venue_error;
    }
    return '';
}

/**
 * Validate input fields.
 * 
 * @param string $venue_name The venue name input.
 *
 * @return string An error message if there is an empty inputs, otherwise empty string.
 */
function validateVenueEmptyFields(string $venue): string {
    if (empty($venue)) {
        return 'Venue name field is required.';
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
function checkVenueDuplicate(object $pdo, string $id, string $venue): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM venues WHERE venue_name = :venue_name AND venue_name != :venue_name;');
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Venue name ID ' . $id . ' update failed: already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check venue name query failed. Error: ' . $e->getMessage());
    }
}

function checkCreateVenueDuplicate(object $pdo, string $venue): string {   
    try {
        $stmt = $pdo->prepare('SELECT * FROM venues WHERE venue_name = :venue_name AND venue_name != :venue_name;');
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Venue name '.$venue.' is already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check venue name query failed. Error: ' . $e->getMessage());
    }
}