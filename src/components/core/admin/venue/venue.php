<?php

declare(strict_types=1);

/**
 * Create a venue name.
 * 
 * @param object $pdo The database connection.
 * @param string $venue_name The venue name input.
 *
 * @return bool Returns true if the venue name creation is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function createVenueName(object $pdo, string $venue_name, string $price): bool {
    try {
        $stmt = $pdo->prepare('INSERT INTO venues (venue_name, price) VALUES (:venue_name, :price);');
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create venue query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Fetch venue names.
 *
 * @param object $pdo The database connection.
 * 
 * @return array Returns the venue names if the venue fetch is successful, otherwise 0.
 * @throws Exception If there was an error querying the database.
 */
function displayVenueNames(object $pdo): array {
    try {
        $query = 'SELECT * FROM venues;';
        $stmt = $pdo->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch venue query failed. Error: ' . $e->getMessage());
    }
}


/**
 * Update a venue name.
 * 
 * @param object $pdo The database connection.
 * @param int $id The venue ID.
 * @param string $venue_name The venue name input.
 *
 * @return bool Returns true if the venue name update is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function updateVenue(object $pdo, int $id, string $venue_name, string $price): bool {
    try {
        $stmt = $pdo->prepare('UPDATE venues SET venue_name = :venue_name, price = :price WHERE venue_id = :venue_id;');
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_STR);
        $stmt->bindParam(':venue_id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    } catch (Exception $e) {
        throw new Exception('Update venue query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Delete the venue name.
 *
 * @param object $pdo The database connection.
 * @param int $venue_id The venue ID.
 * 
 * @return string Returns true if the venue is deleted successfully, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function deleteVenueName(object $pdo, string $venue_id): bool {
    try {
        $query = 'DELETE FROM venues WHERE venue_id = :venue_id;';
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':venue_id', $venue_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete venue query failed. Error: ' . $e->getMessage());
    }
}

function displayVenueOptions(object $pdo): void {
    $venues = displayVenueNames($pdo);

    foreach ($venues as $venue) {
        echo '<option value="' . htmlspecialchars(ucfirst($venue['venue_name'])) . '" 
            data-price="' . htmlspecialchars($venue['price']) . '">
            ' . htmlspecialchars(ucfirst($venue['venue_name'])) . '
            - <span>₱' . htmlspecialchars(ucfirst($venue['price'])) . '/h.</span></option>';
    }
}

