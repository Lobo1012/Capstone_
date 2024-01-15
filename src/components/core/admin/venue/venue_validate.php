<?php

declare(strict_types=1);

// Create venue validator.
function venueCreateValidator(
    string $venue, 
    string $address, 
    string $phone, 
    int $price, 
    string $capacity, 
    string $area, 
    string $amenities, 
    string $restrictions, 
    string $description, 
    array $main_photo, 
    array $photo_1, 
    array $photo_2, 
    array $photo_3
): string {
    if ($error = validateInputFields($venue, $price, $main_photo)) {
        return $error;
    } elseif ($error = validateVenueName($venue)) {
        return $error;
    } elseif ($error = validateVenueAddress($address)) {
        return $error;
    } elseif ($error = validateVenuePhone($phone)) {
        return $error;
    } elseif ($error = validatePrice($price)) {
        return $error;
    } elseif ($error = validateCapacity($capacity)) {
        return $error;
    } elseif ($error = validateArea($area)) {
        return $error;
    } elseif ($error = validateAmenities($amenities)) {
        return $error;
    } elseif ($error = validateRestrictions($restrictions)) {
        return $error;
    } elseif ($error = validateVenueDescription($description)) {
        return $error;
    } elseif ($error = validatePhoto($main_photo, $photo_1, $photo_2, $photo_3)) {
        return $error;
    }
    return '';
}

// Edit venue validator.
function venueEditValidator(
    object $pdo, 
    string $venue, 
    string $address, 
    string $phone, 
    int $price, 
    string $capacity, 
    string $area, 
    string $amenities, 
    string $restrictions, 
    string $description, 
    string $status, 
    array $main_photo, 
    array $photo_1, 
    array $photo_2, 
    array $photo_3, 
    int $id
): string {
    if ($error = validateNoChanges(
        $pdo, 
        $venue, 
        $address, 
        $phone, 
        $price, 
        $capacity, 
        $area, 
        $amenities, 
        $restrictions, 
        $description, 
        $status, 
        $main_photo, 
        $photo_1, 
        $photo_2, 
        $photo_3, 
        $id
    )) {
        return $error;
    } elseif ($error = validateVenueName($venue)) {
        return $error;
    } elseif ($error = validateVenueAddress($address)) {
        return $error;
    } elseif ($error = validateVenuePhone($phone)) {
        return $error;
    } elseif ($error = validatePrice($price)) {
        return $error;
    } elseif ($error = validateCapacity($capacity)) {
        return $error;
    } elseif ($error = validateArea($area)) {
        return $error;
    } elseif ($error = validateAmenities($amenities)) {
        return $error;
    } elseif ($error = validateRestrictions($restrictions)) {
        return $error;
    } elseif ($error = validateVenueDescription($description)) {
        return $error;
    } elseif ($error = validatePhoto($main_photo, $photo_1, $photo_2, $photo_3)) {
        return $error;
    }
    return '';
}

// Validate input fields.
function validateInputFields(string $venue, int $price, array $main_photo): string {
    if (empty($venue) || $price === 0 || empty($main_photo['name'])) {
        return 'All fields are required, except additional photos.';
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

// Validate address.
function validateVenueAddress(string $address): string {
    if (strlen($address) < 2) {
        return 'Address is too short.';
    } elseif (strlen($address) > 255) {
        return 'Address is too long.';
    }
    return '';
}

// Validate phone.
function validateVenuePhone(string $phone): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    }
    return '';
}

// Validate venue capacity.
function validateCapacity(string $capacity): string {
    if (strlen($capacity) < 1) {
        return 'Venue capacity is too short.';
    } elseif (strlen($capacity) > 200) {
        return 'venue capacity is too long.';
    }
    return '';
}

// Validate venue area.
function validateArea(string $area): string {
    if (strlen($area) < 2) {
        return 'Venue area is too short.';
    } elseif (strlen($area) > 200) {
        return 'venue area is too long.';
    }
    return '';
}

// Validate venue amenities.
function validateAmenities(string $amenities): string {
    if (strlen($amenities) < 2) {
        return 'Venue amenities is too short.';
    } elseif (strlen($amenities) > 200) {
        return 'venue amenities is too long.';
    }
    return '';
}

// Validate venue $restrictions.
function validateRestrictions(string $restrictions): string {
    if (strlen($restrictions) < 2) {
        return 'Venue $restrictions is too short.';
    } elseif (strlen($restrictions) > 200) {
        return 'venue $restrictions is too long.';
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
function validatePhoto($main_photo, $photo_1, $photo_2, $photo_3): string {
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'JPG', 'JPEG', 'PNG', 'GIF'];
    $max_size = 5 * 1024 * 1024; // 5MB

    $image_type_1 = strtolower(pathinfo($main_photo['name'], PATHINFO_EXTENSION));
    $image_type_2 = strtolower(pathinfo($photo_1['name'], PATHINFO_EXTENSION));
    $image_type_3 = strtolower(pathinfo($photo_2['name'], PATHINFO_EXTENSION));
    $image_type_4 = strtolower(pathinfo($photo_3['name'], PATHINFO_EXTENSION));

    if (
        empty($main_photo['tmp_name']) || 
        empty($photo_1['tmp_name']) || 
        empty($photo_2['tmp_name']) || 
        empty($photo_3['tmp_name'])
    ) {
        return '';
    } elseif (
        !in_array($image_type_1, $allowed_types) ||
        !in_array($image_type_2, $allowed_types) ||
        !in_array($image_type_3, $allowed_types) ||
        !in_array($image_type_4, $allowed_types)
    ) {
        return 'Invalid image type. Allowed: jpg, jpeg, png, gif.';
    } elseif ($main_photo['size'] > $max_size) {
        return 'Image is too large. Maximum 5MB.';
    }
    return '';
}

// Validate venue input changes.
function validateNoChanges(
    object $pdo, 
    string $venue, 
    string $address,
    string $phone,
    int $price, 
    string $capacity, 
    string $area, 
    string $amenities, 
    string $restrictions, 
    string $description, 
    string $status, 
    array $main_photo, 
    array $photo_1, 
    array $photo_2, 
    array $photo_3, 
    int $id
): string {
    try {
        $get_query = 'SELECT * FROM venues WHERE venue_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $venue_ = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            $venue_['venue_name'] === $venue && 
            $venue_['location'] === $address && 
            $venue_['contact'] === $phone && 
            (int)$venue_['price'] === $price &&
            $venue_['capacity'] === $capacity &&
            $venue_['area'] === $area &&
            $venue_['amenities'] === $amenities &&
            $venue_['restrictions'] === $restrictions &&
            $venue_['description'] === $description &&
            $venue_['status'] === $status &&
            empty($main_photo['name']) &&
            empty($photo_1['name']) &&
            empty($photo_2['name']) &&
            empty($photo_3['name'])
        ) {
            return 'No changes made to venue ID ' . $id . '.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate venue data changes failed. Error: ' . $e->getMessage());
    }
}