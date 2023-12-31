<?php

declare(strict_types=1);

// GCash update validator.
function updateGCashRecordValidator(object $pdo, string $gcash_number, array $gcash_qr_code, int $id): string {
    if ($error = validateNoChanges($pdo, $gcash_number, $gcash_qr_code, $id)) {
        return $error;
    } elseif ($error = validateGCashNumber($gcash_number)) {
        return $error;
    } elseif ($error = validateGCashQRCode($gcash_qr_code)) {
        return $error;
    }
    return '';
}

// Validates GCash number.
function validateGCashNumber(string $gcash_number): string {
    if (strlen(preg_replace('@\D@', '', $gcash_number)) != 11) {
        return 'GCash number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $gcash_number)) {
        return 'GCash number can only contain digits.';
    }
    return '';
}

// Validates GCash QR code photo.
function validateGCashQRCode(array $gcash_qr_code): string {
    $allowed_types = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
    $max_size = 5 * 1024 * 1024; // 5MB

    $image_type = strtolower(pathinfo($gcash_qr_code['name'], PATHINFO_EXTENSION));

    if (empty($gcash_qr_code['tmp_name'])) {
        return '';
    } elseif (!in_array($image_type, $allowed_types)) {
        return 'Invalid image type. Allowed: jpg, jpeg, png, gif.';
    } elseif ($gcash_qr_code['size'] > $max_size) {
        return 'Image is too large. Maximum 5MB.';
    }
    return '';
}

// Validate GCash input changes.
function validateNoChanges(object $pdo, string $gcash_number, array $gcash_qr_code, int $id): string {
    try {
        $get_query = 'SELECT * FROM gcash WHERE gcash_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $gcash_ = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($gcash_['gcash_number'] === $gcash_number && empty($gcash_qr_code['name'])) {
            return 'No changes made to GCash Info';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate GCash data changes failed. Error: ' . $e->getMessage());
    }
}