<?php

declare(strict_types=1);

// Create venue.
function createVenue(object $pdo, string $venue, int $price, array $photo): bool {
    try {
        $pdo->beginTransaction();
        
        // Create new venue.
        $insert_venue_query = 'INSERT INTO venues (venue_name, price) VALUES (:venue_name, :price);';

        $stmt = $pdo->prepare($insert_venue_query);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_INT);
        $stmt->execute();

        // Get the last inserted ID
        $last_inserted_id = $pdo->lastInsertId();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/venue';
            $venue_folder = $upload_folder . '/' . $last_inserted_id;

            if (!file_exists($venue_folder)) {
                mkdir($venue_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $venue_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the venue's photo file name in the database
                $insert_photo_query = 'UPDATE venues SET photo = :photo WHERE venue_id = :id;';

                $stmt = $pdo->prepare($insert_photo_query);
                $stmt->bindValue(':id', $last_inserted_id, PDO::PARAM_INT);
                $stmt->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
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
function updateVenue(object $pdo, int $id, string $venue, int $price, array $photo): bool {
    try {
        $pdo->beginTransaction();
        
        // Update venue information.
        $update_venue_query = 'UPDATE venues SET venue_name = :venue_name, price = :price WHERE venue_id = :id;';

        $stmt = $pdo->prepare($update_venue_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/venue';
            $venue_folder = $upload_folder . '/' . $id;

            if (!file_exists($venue_folder)) {
                mkdir($venue_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $venue_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the venue's photo file name in the database
                $update_photo_query = 'UPDATE venues SET photo = :photo WHERE venue_id = :id;';

                $stmt = $pdo->prepare($update_photo_query);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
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

// Displays an HTML table of venue information.
function displayVenuesTable(object $pdo): void {
    foreach (displayVenueNames($pdo) as $venue) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($venue['venue_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($venue['venue_name']) . '</p></td>';
            echo '<td><p class="small">₱' . htmlspecialchars(number_format((float)$venue['price'], 2, '.', ',')) . '</p></td>';

            if ($venue['photo'] !== 'N/A') {
                echo '<td><img src="../../src/uploads/venue/' . htmlspecialchars(strval($venue['venue_id'])) . '/' . htmlspecialchars($venue['photo']) . '" class="user-image rounded shadow" style="cursor:pointer" height="30" width="30" alt="Venue" title="Click to view"></td>';
            } else {
                echo '<td><img src="../assets/image/evsu-2.png" class="user-image rounded shadow" style="cursor:pointer" height="30" width="30" alt="Venue" title="Click to view"></td>';
            }

            echo '<td>
                <button class="btn btn-primary btn-sm editVenuebtn" data-id="' . $venue['venue_id'] . '" title="Edit"><i class="bi bi-pen-fill"></i></button>
                <button class="btn btn-danger btn-sm deleteVenuebtn" data-id="' . $venue['venue_id'] .'" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}