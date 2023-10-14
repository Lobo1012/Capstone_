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
function creatVenueName(object $pdo, string $venue_name): bool {
    try {
        $stmt = $pdo->prepare('INSERT INTO venues (venue_name) VALUES (:venue_name);');
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $_SESSION['venue-success-msg'] =  'New Venue named "'.$venue_name.'" has been created successfully.';
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create Venue Query Failed. Error: ' . $e->getMessage());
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
        throw new Exception('Fetch Venue Query Failed. Error: ' . $e->getMessage());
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
function updateVenue(object $pdo, int $id, string $venue_name): bool {
    try {
        $stmt = $pdo->prepare('UPDATE venues SET venue_name = :venue_name WHERE id = :id;');
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $_SESSION['venue-success-msg'] =  'The name of Venue number '.$id.'  has been updated successfully.';
            return true;
        }

        return false;
    } catch (Exception $e) {
        throw new Exception('Update Venue Query Failed. Error: ' . $e->getMessage());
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
        $query = 'DELETE FROM venues WHERE id = :venue_id;';
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':venue_id', $venue_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $_SESSION['venue-success-msg'] =  'The Venue number '.$venue_id.' has been deleted successfully.';
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete Venue Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Delete the venue name.
 *
 * @param object $pdo The database connection.
 * 
 * @return void.
 */
function iterateVenues(object $pdo): void {
    foreach (displayVenueNames($pdo) as $venue) {
        echo '<option value=\'' . ucfirst($venue['venue_name']) . '\'>' . ucfirst($venue['venue_name']) . '</option>';
    }
}