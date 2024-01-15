<?php

declare(strict_types=1);

// Create venue.
function createVenue(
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
    array $photo_3 
): bool {
    try {
        $pdo->beginTransaction();
        
        // Create new venue.
        $insert_venue_query = <<<'SQL'
            INSERT INTO venues (venue_name, location, contact, price, capacity, area, amenities, restrictions, description, status) 
            VALUES (:venue_name, :location, :contact, :price, :capacity, :area, :amenities, :restrictions, :desc, :status);
        SQL;

        $stmt = $pdo->prepare($insert_venue_query);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':location', $address, PDO::PARAM_STR);
        $stmt->bindParam(':contact', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_INT);
        $stmt->bindParam(':capacity', $capacity, PDO::PARAM_STR);
        $stmt->bindParam(':area', $area, PDO::PARAM_STR);
        $stmt->bindParam(':amenities', $amenities, PDO::PARAM_STR);
        $stmt->bindParam(':restrictions', $restrictions, PDO::PARAM_STR);
        $stmt->bindParam(':desc', $description, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->execute();

        // Get the last inserted ID
        $last_inserted_id = $pdo->lastInsertId();

        // Check if the main photo was uploaded successfully
        if (!empty($main_photo['tmp_name']) && is_uploaded_file($main_photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/venue';
            $venue_folder = $upload_folder . '/' . $last_inserted_id;

            if (!file_exists($venue_folder)) {
                mkdir($venue_folder, 0755, true);
            }

            $file_extension_main = pathinfo($main_photo['name'], PATHINFO_EXTENSION);
            $unique_name_main = uniqid() . '.' . $file_extension_main;
            $image_path_main = $venue_folder . '/' . $unique_name_main;

            if (move_uploaded_file($main_photo['tmp_name'], $image_path_main)) {
                // Update the venue's main photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE venues 
                    SET main_photo = :main_photo 
                    WHERE venue_id = :id;
                SQL;

                $stmt_photo = $pdo->prepare($update_photo_query);
                $stmt_photo->bindValue(':id', $last_inserted_id, PDO::PARAM_INT);
                $stmt_photo->bindValue(':main_photo', $unique_name_main, PDO::PARAM_STR);
                $stmt_photo->execute();
            } else {
                return false;
            }
        }
        
        // Check and update photo_1 if provided
        if (!empty($photo_1['tmp_name']) && is_uploaded_file($photo_1['tmp_name'])) {
            $file_extension_1 = pathinfo($photo_1['name'], PATHINFO_EXTENSION);
            $unique_name_1 = uniqid() . '.' . $file_extension_1;
            $image_path_1 = $venue_folder . '/' . $unique_name_1;

            if (move_uploaded_file($photo_1['tmp_name'], $image_path_1)) {
                // Update the venue's photo_1 file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE venues 
                    SET photo_1 = :photo_1 
                    WHERE venue_id = :id;
                SQL;

                $stmt_photo = $pdo->prepare($update_photo_query);
                $stmt_photo->bindValue(':id', $last_inserted_id, PDO::PARAM_INT);
                $stmt_photo->bindValue(':photo_1', $unique_name_1, PDO::PARAM_STR);
                $stmt_photo->execute();
            } else {
                return false;
            }
        }

        // Check and update photo_2 if provided
        if (!empty($photo_2['tmp_name']) && is_uploaded_file($photo_2['tmp_name'])) {
            $file_extension_2 = pathinfo($photo_2['name'], PATHINFO_EXTENSION);
            $unique_name_2 = uniqid() . '.' . $file_extension_2;
            $image_path_2 = $venue_folder . '/' . $unique_name_2;

            if (move_uploaded_file($photo_2['tmp_name'], $image_path_2)) {
                // Update the venue's photo_2 file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE venues 
                    SET photo_2 = :photo_2 
                    WHERE venue_id = :id;
                SQL;

                $stmt_photo = $pdo->prepare($update_photo_query);
                $stmt_photo->bindValue(':id', $last_inserted_id, PDO::PARAM_INT);
                $stmt_photo->bindValue(':photo_2', $unique_name_2, PDO::PARAM_STR);
                $stmt_photo->execute();
            } else {
                return false;
            }
        }

        // Check and update photo_3 if provided
        if (!empty($photo_3['tmp_name']) && is_uploaded_file($photo_3['tmp_name'])) {
            $file_extension_3 = pathinfo($photo_3['name'], PATHINFO_EXTENSION);
            $unique_name_3 = uniqid() . '.' . $file_extension_3;
            $image_path_3 = $venue_folder . '/' . $unique_name_3;

            if (move_uploaded_file($photo_3['tmp_name'], $image_path_3)) {
                // Update the venue's photo_3 file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE venues 
                    SET photo_3 = :photo_3 
                    WHERE venue_id = :id;
                SQL;

                $stmt_photo = $pdo->prepare($update_photo_query);
                $stmt_photo->bindValue(':id', $last_inserted_id, PDO::PARAM_INT);
                $stmt_photo->bindValue(':photo_3', $unique_name_3, PDO::PARAM_STR);
                $stmt_photo->execute();
            } else {
                return false;
            }
        }

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Create venue failed. Error: ' . $e->getMessage());
    }
}

// Update venue.
function updateVenue(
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
): bool {
    try {
        $pdo->beginTransaction();

        // Update venue information.
        $update_venue_query = <<<'SQL'
            UPDATE venues
            SET venue_name = :venue_name, 
                location = :location, 
                contact = :contact, 
                price = :price, 
                capacity = :capacity,
                area = :area,
                amenities = :amenities,
                restrictions = :restrictions,
                description = :desc, 
                status = :status
            WHERE venue_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_venue_query);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':location', $address, PDO::PARAM_STR);
        $stmt->bindParam(':contact', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_INT);
        $stmt->bindParam(':capacity', $capacity, PDO::PARAM_STR);
        $stmt->bindParam(':area', $area, PDO::PARAM_STR);
        $stmt->bindParam(':amenities', $amenities, PDO::PARAM_STR);
        $stmt->bindParam(':restrictions', $restrictions, PDO::PARAM_STR);
        $stmt->bindParam(':desc', $description, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // // Update status if provided
        // if (!empty($status)) {
        //     $update_status_query = <<<'SQL'
        //         UPDATE venues 
        //         SET status = :status 
        //         WHERE venue_id = :id;
        //     SQL;

        //     $stmt_status = $pdo->prepare($update_status_query);
        //     $stmt_status->bindValue(':id', $id, PDO::PARAM_INT);
        //     $stmt_status->bindValue(':status', $status, PDO::PARAM_STR);
        //     $stmt_status->execute();
        // }

        // Update main photo if provided
        if (!empty($main_photo['tmp_name']) && is_uploaded_file($main_photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/venue';
            $venue_folder = $upload_folder . '/' . $id; // Use the existing venue ID

            $file_extension_main = pathinfo($main_photo['name'], PATHINFO_EXTENSION);
            $unique_name_main = uniqid() . '.' . $file_extension_main;
            $image_path_main = $venue_folder . '/' . $unique_name_main;

            if (move_uploaded_file($main_photo['tmp_name'], $image_path_main)) {
                // Update the venue's main photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE venues 
                    SET main_photo = :main_photo 
                    WHERE venue_id = :id;
                SQL;

                $stmt_photo = $pdo->prepare($update_photo_query);
                $stmt_photo->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt_photo->bindValue(':main_photo', $unique_name_main, PDO::PARAM_STR);
                $stmt_photo->execute();
            } else {
                return false;
            }
        }

        // Update photo_1 if provided
        if (!empty($photo_1['tmp_name']) && is_uploaded_file($photo_1['tmp_name'])) {
            $upload_folder = '../../../../uploads/venue';
            $venue_folder = $upload_folder . '/' . $id; // Use the existing venue ID

            $file_extension_main = pathinfo($photo_1['name'], PATHINFO_EXTENSION);
            $unique_name_main = uniqid() . '.' . $file_extension_main;
            $image_path_main = $venue_folder . '/' . $unique_name_main;

            if (move_uploaded_file($photo_1['tmp_name'], $image_path_main)) {
                // Update the venue's main photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE venues 
                    SET photo_1 = :photo_1 
                    WHERE venue_id = :id;
                SQL;

                $stmt_photo = $pdo->prepare($update_photo_query);
                $stmt_photo->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt_photo->bindValue(':photo_1', $unique_name_main, PDO::PARAM_STR);
                $stmt_photo->execute();
            } else {
                return false;
            }
        }
        
        // Update photo_2 if provided
        if (!empty($photo_2['tmp_name']) && is_uploaded_file($photo_2['tmp_name'])) {
            $upload_folder = '../../../../uploads/venue';
            $venue_folder = $upload_folder . '/' . $id; // Use the existing venue ID

            $file_extension_main = pathinfo($photo_2['name'], PATHINFO_EXTENSION);
            $unique_name_main = uniqid() . '.' . $file_extension_main;
            $image_path_main = $venue_folder . '/' . $unique_name_main;

            if (move_uploaded_file($photo_2['tmp_name'], $image_path_main)) {
                // Update the venue's main photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE venues 
                    SET photo_2 = :photo_2 
                    WHERE venue_id = :id;
                SQL;

                $stmt_photo = $pdo->prepare($update_photo_query);
                $stmt_photo->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt_photo->bindValue(':photo_2', $unique_name_main, PDO::PARAM_STR);
                $stmt_photo->execute();
            } else {
                return false;
            }
        }

        // Update photo_3 if provided
        if (!empty($photo_3['tmp_name']) && is_uploaded_file($photo_3['tmp_name'])) {
            $upload_folder = '../../../../uploads/venue';
            $venue_folder = $upload_folder . '/' . $id; // Use the existing venue ID

            $file_extension_main = pathinfo($photo_3['name'], PATHINFO_EXTENSION);
            $unique_name_main = uniqid() . '.' . $file_extension_main;
            $image_path_main = $venue_folder . '/' . $unique_name_main;

            if (move_uploaded_file($photo_3['tmp_name'], $image_path_main)) {
                // Update the venue's main photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE venues 
                    SET photo_3 = :photo_3 
                    WHERE venue_id = :id;
                SQL;

                $stmt_photo = $pdo->prepare($update_photo_query);
                $stmt_photo->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt_photo->bindValue(':photo_3', $unique_name_main, PDO::PARAM_STR);
                $stmt_photo->execute();
            } else {
                return false;
            }
        }
        
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update venue failed. Error: ' . $e->getMessage());
    }
}

// Fetch venues.
function displayVenueNames(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM venues;';

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch venue data failed. Error: ' . $e->getMessage());
    }
}

// Fetch available venues.
function displayAvailableVenue(object $pdo): array {
    try {
        $get_query = "SELECT * FROM venues WHERE status = 'available';";

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch venue data failed. Error: ' . $e->getMessage());
    }
}

// Delete venue.
function deleteVenueName(object $pdo, int $id): bool {
    try {
        $get_query = 'DELETE FROM venues WHERE venue_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete venue name failed. Error: ' . $e->getMessage());
    }
}

// Fetch venue details.
function getVenueDetails(object $pdo, int $id): array {
    try {
        $get_query = 'SELECT * FROM venues WHERE venue_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        }

        return [];
    } catch (Exception $e) {
        throw new Exception('Get venue details failed. Error: ' . $e->getMessage());
    }
}

// Fetch venue price row from the database.
function getVenuePriceRow(object $pdo, string $venue_name): string {
    try {
        $get_query = 'SELECT price FROM venues WHERE venue_name = :venue_name;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return $row['price'];
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch venue price data failed. Error: ' . $e->getMessage());
    }
}

// Fetch venue row from the database.
function getVenueRow(object $pdo, int $id): string {
    try {
        $get_query = 'SELECT * FROM venues WHERE venue_id = :id';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch venue row data failed. Error: ' . $e->getMessage());
    }
}

// Display a venue option.
function displayVenueOptions(object $pdo): void {
    foreach (displayVenueNames($pdo) as $venue) {
        echo '<option value="' . 
            htmlspecialchars(ucfirst($venue['venue_name'])) . '" data-price="' . 
            htmlspecialchars($venue['price']) . '">' . 
            htmlspecialchars(ucfirst($venue['venue_name'])) . 
        '</option>';
    }
}

// Display venue option for booking.
function displayBookingVenue(object $pdo): void {
    // Check if the key "selected_venue" is set in the $_GET array
    $selectedVenueId = isset($_GET['selected_venue']) ? $_GET['selected_venue'] : null;

    // Check if $selectedVenueId is not set or empty, then don't display any options
    foreach (displayAvailableVenue($pdo) as $venue) {
        $venueName = htmlspecialchars(ucfirst($venue['venue_name']));
        $isSelected = ($venue['venue_id'] == $selectedVenueId);

        echo '<option value="' . $venueName . '" data-price="' . htmlspecialchars($venue['price']) . '" ' . ($isSelected ? 'selected' : '') . '>' . $venueName . '</option>';
    }
}