<?php

declare(strict_types=1);

// Create venue validator.
function venueCreateValidator(object $pdo, string $venue, float $price): string {
    if ($error = validateInputFields($venue, $price)) {
        return $error;
    } elseif ($error = validateVenueName($venue)) {
        return $error;
    } elseif ($error = validatePrice($price)) {
        return $error;
    } elseif ($error = validateDuplicate($pdo, $venue)) {
        return $error;
    }
    return '';
}

// Edit venue validator.
function venueEditValidator(object $pdo, string $venue, float $price, int $id): string {
    if ($error = validateVenueName($venue)) {
        return $error;
    } elseif ($error = validatePrice($price)) {
        return $error;
    } elseif ($error = validateDuplicate($pdo, $venue)) {
        return $error;
    } elseif ($error = validateNoChanges($pdo, $venue, $id)) {
        return $error;
    }
    return '';
}

// Validate input fields.
function validateInputFields(string $venue, float $price): string {
    if (empty($venue) || $price === 0) {
        return 'All fields are required.';
    }
    return '';
}

// Validate venue name.
function validateVenueName(string $venue): string {
    if (strlen($venue) < 2) {
        return 'Venue name is too short.';
    } elseif (strlen($venue) > 50) {
        return 'venue name is too long.';
    }
    return '';
}

// Validate venue price.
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

// Validate venue name duplicates.
function validateDuplicate(object $pdo, string $venue): string {   
    try {
        $get_query = 'SELECT * FROM venues WHERE venue_name = :venue_name AND venue_name != :venue_name;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Venue ' . $venue . ' already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check venue name failed. Error: ' . $e->getMessage());
    }
}

// Validate venue input changes.
function validateNoChanges(object $pdo, string $venue, int $id): string {
    try {
        $get_query = 'SELECT * FROM venues WHERE venue_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $venue_ = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($venue_['venue_name'] === $venue) {
            return 'No changes made to venue ID ' . $id . '.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate venue data changes failed. Error: ' . $e->getMessage());
    }
}