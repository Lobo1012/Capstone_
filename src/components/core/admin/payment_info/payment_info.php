<?php

declare(strict_types=1);

// Updates the GCash in the database and uploads the GCash QR code photo, if provided.
function updateGCashRecord(
    object $pdo,
    string $gcash_number,
    array $gcash_qr_code,
    int $id
): bool {
    try {
        $pdo->beginTransaction();

        // Update the gcash
        $update_query = <<<'SQL'
            UPDATE gcash
            SET gcash_number = :gcash_number
            WHERE gcash_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':gcash_number', $gcash_number, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($gcash_qr_code['tmp_name']) && is_uploaded_file($gcash_qr_code['tmp_name'])) {
            $upload_folder = '../../../../uploads/gcash';
            $gcash_folder = $upload_folder . '/' . $id;

            if (!file_exists($gcash_folder)) {
                mkdir($gcash_folder, 0755, true);
            }

            $file_extension = pathinfo($gcash_qr_code['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $gcash_folder . '/' . $unique_name;

            if (move_uploaded_file($gcash_qr_code['tmp_name'], $image_path)) {
                // Update the gcash QR code photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE gcash
                    SET gcash_qr = :gcash_qr
                    WHERE gcash_id = :id;
                SQL;

                $stmt_photo = $pdo->prepare($update_photo_query);
                $stmt_photo->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt_photo->bindValue(':gcash_qr', $unique_name, PDO::PARAM_STR);
                $stmt_photo->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        $pdo->commit();
        return true; // Successful update
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update GCash failed. Error: ' . $e->getMessage());
    }
}

// Function to return an associative array with GCash ID as key
function fetchGCashData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM gcash;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        $gcashData = [];

        while ($gcash = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $gcashData[$gcash['gcash_id']] = $gcash;
        }

        return $gcashData;
    } catch (Exception $e) {
        throw new Exception('Fetch GCash data failed. Error: ' . $e->getMessage());
    }
}