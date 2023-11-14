<?php

declare(strict_types=1);

// Validator for edit page
function editPageValidator(object $pdo, string $brand, string $title, string $hero, string $about, array $photo): string {
    if ($error = validateNoChanges($pdo, $brand, $title, $hero, $about, $photo)) {
        return $error;
    } elseif ($error = validateBrand($brand)) {
        return $error;
    } elseif ($error = validateTitle($title)) {
        return $error;
    } elseif ($error = validateHero($hero)) {
        return $error;
    } elseif ($error = validateAbout($about)) {
        return $error;
    } elseif ($error = validatePhoto($photo)) {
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
    } elseif (strlen($about) > 800) {
        return 'About is too long.';
    }
    return '';
}

// Validates the photo.
function validatePhoto(array $photo): string {
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'JPG', 'JPEG', 'PNG', 'GIF', 'JPG'];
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

// Validate page input changes.
function validateNoChanges(object $pdo, string $brand, string $title, string $hero, string $about, array $photo): string {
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
            empty($photo['name'])
        ) {
            return 'No changes were made.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate page data changes failed. Error: ' . $e->getMessage());
    }
}