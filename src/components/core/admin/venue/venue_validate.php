<?php

declare(strict_types=1);

// Create venue validator.
function venueCreateValidator(object $pdo, string $venue, int $price, string $description, array $photo): string {
    if ($error = validateInputFields($venue, $price, $photo)) {
        return $error;
    } elseif ($error = validateVenueName($venue)) {
        return $error;
    } elseif ($error = validateVenueDescription($description)) {
        return $error;
    } elseif ($error = validatePrice($price)) {
        return $error;
    } elseif ($error = validatePhoto($photo)) {
        return $error;
    }
    return '';
}

// Edit venue validator.
function venueEditValidator(object $pdo, string $venue, int $price, string $description, array $photo, int $id): string {
    if ($error = validateNoChanges($pdo, $venue, $price, $description, $photo, $id)) {
        return $error;
    } elseif ($error = validateVenueName($venue)) {
        return $error;
    } elseif ($error = validateVenueDescription($description)) {
        return $error;
    } elseif ($error = validatePrice($price)) {
        return $error;
    }
    return '';
}

// Validate input fields.
function validateInputFields(string $venue, int $price, array $photo): string {
    if (empty($venue) || $price === 0 || empty($photo['name'])) {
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

// Validate venue description.
function validateVenueDescription(string $description): string {
    if (strlen($description) < 5) {
        return 'Description is too short.';
    }
    return '';
}

// Validate venue price.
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

// Validates a photo.
function validatePhoto(array $photo): string {
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'JPG', 'JPEG', 'PNG', 'GIF'];
    $max_size = 5 * 1024 * 1024; // 5MB

    $image_type = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));

    if (empty($photo['tmp_name'])) {
        return '';
    } elseif (!in_array($image_type, $allowed_types)) {
        return 'Invalid image type. Allowed: jpg, jpeg, png, gif.';
    } elseif ($photo['size'] > $max_size) {
        return 'Image is too large. Maximum 5MB.';
    }
    return '';
}

// Validate venue input changes.
function validateNoChanges(object $pdo, string $venue, int $price, string $description, array $photo, int $id): string {
    try {
        $get_query = 'SELECT * FROM venues WHERE venue_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $venue_ = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            $venue_['venue_name'] === $venue && 
            (int)$venue_['price'] === $price &&
            $venue_['description'] === $description &&
            empty($photo['name'])
        ) {
            return 'No changes made to venue ID ' . $id . '.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate venue data changes failed. Error: ' . $e->getMessage());
    }
}