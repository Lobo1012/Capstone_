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
        throw new Exception('Fetch Booking Query Failed. Error: ' . $e->getMessage());
    }
}

<<<<<<< HEAD
function displayCustomerBookings(object $pdo): array {
    try {
        $read_query = 'SELECT * FROM bookings;';
        $stmt = $pdo->prepare($read_query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch Booking Query Failed. Error: ' . $e->getMessage());
    }
}
=======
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


    function displayUserBookingsToAdmin(object $pdo): void {
        try {
            // Iterates over the approval requests and displays them in a table.
            foreach(displayBookings($pdo) as $booking) {
                echo '<tr>';
                echo '<td>' . $booking['event_name'] . '</td>';
                echo '<td>' . $booking['organization'] . '</td>';
                echo '<td>' . $booking['description'] . '</td>';
                echo '<td>' . $booking['venue_name'] . '</td>';
                echo '<td>' . date('m/d/Y g:i A', strtotime($booking['event_started'])) . '</td>';
                echo '<td>' . date('m/d/Y g:i A', strtotime($booking['event_ended'])) . '</td>';
                echo '<td>    
                            <button class="btn btn-secondary btn-sm details"><i class="bi bi-search"></i></button>
                            <button class="btn btn-primary btn-sm edit"><i class="bi bi-pen-fill"></i></button>
                            <button class="btn btn-danger btn-sm delete"><i class="bi bi-trash-fill"></i></button>
                        </td>';
                echo '</tr>';
            }
        } catch (Exception $e) {
            throw new Exception('Fetch Bookings Data Failed. Error: ' . $e->getMessage());
        }
    }

    
>>>>>>> parent of e8cf8ab (folder, file, code rename and fixes.)
