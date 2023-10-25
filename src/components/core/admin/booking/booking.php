<?php

declare(strict_types=1);

/**
 * Create approval request.
 * 
 * @param object $pdo The database connection.
 * @param string $event_name The event name input.
 * @param string $organization The organization input.
 * @param string $description The description input.
 * @param string $venue_name The venue input.
 * @param string $event_started The event_started datetime.
 * @param string $event_ended The event_ended datetime.
 *
 * @return bool Returns true if the booking creation is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function createBooking(
    object $pdo,
    string $event_name,
    string $organization,
    string $description,
    string $venue_name,
    string $event_started,
    string $event_ended
): bool {
    try {
        // Heredoc syntax
        $insert_query = <<<'SQL'
            INSERT INTO bookings (event_name, organization, description, venue_name, event_started, event_ended)
            VALUES (:event_name, :organization, :description, :venue_name, :event_started, :event_ended);
        SQL;

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':event_name',  $event_name, PDO::PARAM_STR);
        $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create Booking Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Fetch booking.
 *
 * @param object $pdo The database connection.
 * 
 * @return array Returns the booking data if the query is successful, otherwise 0.
 * @throws Exception If there was an error querying the database.
 */
function displayBookings(object $pdo): array {
    try {
        $read_query = 'SELECT * FROM bookings;';
        $stmt = $pdo->prepare($read_query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch Bookings Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Display bookings.
 *
 * @param object $pdo The database connection.
 *
 * @return void
 * @throws Exception If there was an error querying the database.
 */
function displayUserBookings(object $pdo): void {
    try {
        // Iterates over the approval requests and displays them in a table.
        foreach(displayBookings($pdo) as $booking) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($booking['event_name']) . '</td>';
            echo '<td>' . htmlspecialchars($booking['organization']) . '</td>';
            echo '<td>' . htmlspecialchars($booking['description']) . '</td>';
            echo '<td>' . htmlspecialchars($booking['venue_name']) . '</td>';
            echo '<td>' . date('m/d/Y g:i A', strtotime($booking['event_started'])) . '</td>';
            echo '<td>' . date('m/d/Y g:i A', strtotime($booking['event_ended'])) . '</td>';
            echo '</tr>';
        }
    } catch (Exception $e) {
        throw new Exception('Fetch Bookings Data Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Archive the deleted booking.
 *
 * @param object $pdo The database connection.
 * @param string $booking_id The hidden booking_id input.
 * @param string $event_name The hidden event name input.
 * @param string $event_type The hidden event type input.
 * @param string organization The hidden organization input.
 * @param string $description The hidden description input.
 * @param string $venue_name The hidden venue name input.
 * @param string $event_started The hidden event started input.
 * @param string $event_ended The hidden event ended input.
 * @param string $booked_by The hidden booked by input.
 * @param string $role The hidden role input.
 * 
 * @return bool Return true if booking archive successfully, otherwise return false.
 * @throws Exception If there was an error querying the database.
 */
function archiveDeletedBooking(
    object $pdo,
    int $booking_id,
    string $event_name,
    string $event_type,
    string $organization,
    string $description,
    string $venue_name,
    string $event_started,
    string $event_ended,
    string $booked_by,
    string $role
): bool {
    try {
        $account_type = 'approver';
        
        $insert_query = <<<'SQL'
            INSERT INTO archive_bookings (event_name, event_type, organization, description, venue_name, event_started, event_ended, bookedBy, role)
            VALUES (:event_name, :event_type, :organization, :description, :venue_name, :event_started, :event_ended, :bookedBy, :role);
        SQL;

        // Insert the booking into archive_booking table.
        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
        $stmt->bindParam(':bookedBy', $booked_by, PDO::PARAM_STR);
        $stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $stmt->execute();

        $delete_query = 'DELETE FROM bookings WHERE booking_id = :booking_id;';

        // Delete the booking account.
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Archive Booking Query Failed. Error: ' . $e->getMessage());
    }
}