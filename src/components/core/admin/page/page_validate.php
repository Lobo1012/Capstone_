<?php

declare(strict_types=1);

// Validator for edit page
function editPageValidator(
    object $pdo, 
    string $brand, 
    string $title, 
    string $hero, 
    string $about, 
    array $photo, 
    array $photo_a, 
    array $photo_b
): string {
    if ($error = validateNoChanges($pdo, $brand, $title, $hero, $about, $photo, $photo_a, $photo_b)) {
        return $error;
    } elseif ($error = validateBrand($brand)) {
        return $error;
    } elseif ($error = validateTitle($title)) {
        return $error;
    } elseif ($error = validateHero($hero)) {
        return $error;
    } elseif ($error = validateAbout($about)) {
        return $error;
    } elseif ($error = validatePhoto($photo, $photo_a, $photo_b)) {
        return $error;
    }
    return '';
}

// Validates the brand input field.
function validateBrand(string $brand): string {
    if (strlen($brand) < 2) {
        return 'Brand name is too short.';
    } elseif (strlen($brand) > 20) {
        return 'Brand name is too long.';
    }
    return '';
}

// Validates the title input field.
function validateTitle(string $title): string {
    if (strlen($title) < 4) {
        return 'Title is too short.';
    } elseif (strlen($title) > 50) {
        return 'Title is too long.';
    }
    return '';
}

// Validates the about input field.
function validateHero(string $hero): string {
    if (strlen($hero) < 4) {
        return 'Hero is too short.';
    } elseif (strlen($hero) > 100) {
        return 'Hero is too long.';
    }
    return '';
}

// Validates the about input field.
function validateAbout(string $about): string {
    if (strlen($about) < 4) {
        return 'About is too short.';
    } elseif (strlen($about) > 1500) {
        return 'About is too long.';
    }
    return '';
}

// Validates the photo.
function validatePhoto(array $photo, array $photo_a, array $photo_b): string {
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'JPG', 'JPEG', 'PNG', 'GIF', 'HEIC'];
    $max_size = 5 * 1024 * 1024; // 5MB

    $image_type = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));
    $image_type_a = strtolower(pathinfo($photo_a['name'], PATHINFO_EXTENSION));
    $image_type_b = strtolower(pathinfo($photo_b['name'], PATHINFO_EXTENSION));

    if (empty($photo['tmp_name']) && empty($photo_a['tmp_name']) && empty($photo_b['tmp_name'])) {
        return '';
    }

    if (!empty($photo['tmp_name'])) {
        if (!in_array($image_type, $allowed_types)) {
            return 'Invalid image type for photo. Allowed: jpg, jpeg, png, gif, heif.';
        } elseif ($photo['size'] > $max_size) {
            return 'Image for photo is too large. Maximum 5MB.';
        }
    }

    if (!empty($photo_a['tmp_name'])) {
        if (!in_array($image_type_a, $allowed_types)) {
            return 'Invalid image type for photo_a. Allowed: jpg, jpeg, png, gif, heif.';
        } elseif ($photo_a['size'] > $max_size) {
            return 'Image for photo_a is too large. Maximum 5MB.';
        }
    }

    if (!empty($photo_b['tmp_name'])) {
        if (!in_array($image_type_b, $allowed_types)) {
            return 'Invalid image type for photo_b. Allowed: jpg, jpeg, png, gif, heif.';
        } elseif ($photo_b['size'] > $max_size) {
            return 'Image for photo_b is too large. Maximum 5MB.';
        }
    }

    return '';
}

// Validate page input changes.
function validateNoChanges(object $pdo, string $brand, string $title, string $hero, string $about, array $photo, array $photo_a, array $photo_b): string {
    try {
        $id = 1;

        $get_query = 'SELECT * FROM page WHERE page_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $page = $stmt->fetch();

        if (
            $page['brand'] === $brand &&
            $page['title'] === $title &&
            $page['hero'] === $hero &&
            $page['about'] === $about &&
            empty($photo['name']) &&
            empty($photo_a['name']) &&
            empty($photo_b['name'])
        ) {
            return 'No changes were made.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate page data changes failed. Error: ' . $e->getMessage());
    }
}