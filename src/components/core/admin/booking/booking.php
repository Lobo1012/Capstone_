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
    int $customerRequest_id,
    int $customer_id,
    int $totalPaymetFee
): bool {
    try {
        // Heredoc syntax
        $insert_query = <<<'SQL'
            INSERT INTO bookings (customerRequest_id, customer_id, totalPaymetFee)
            VALUES (:customerRequest_id, :customer_id, :totalPaymetFee);
        SQL;

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':customerRequest_id',  $customerRequest_id, PDO::PARAM_INT);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->bindParam(':totalPaymetFee', $totalPaymetFee, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create booking query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Deletes the approve token for the customer request with the given ID.
 *
 * @param object $pdo The PDO object.
 * @param int $customerRequestId The ID of the customer request.
 *
 * @return bool True if the deletion was successful, or false otherwise.
 *
 * @throws Exception If the deletion query fails.
 */
function deleteApproveToken($pdo, int $customerRequest_id) {
    try {
        $delete_query = 'UPDATE customer_requests SET approve_token = NULL WHERE request_id = :customerRequest_id';

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':customerRequest_id', $customerRequest_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete Approve Token Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Gets all customer requests by the given approve token.
 *
 * @param object $pdo The PDO object.
 * @param string $approveToken The approve token.
 *
 * @return array An array containing the customer requests data, or an empty array if no customer requests are found.
 *
 * @throws Exception If the customer requests query fails.
 */
function getAllCustomerRequestsByApproveToken(object $pdo, string $approve_token): array {
    try {
        $customerRequests = [];
    
        // Get all customer requests with the given approve token
        $getQuery = 'SELECT * FROM customer_requests WHERE approve_token = :approve_token';
    
        $getStmt = $pdo->prepare($getQuery);
        $getStmt->bindParam(':approve_token', $approve_token);
    
        if ($getStmt->execute()) {
            $getSuccess = $getStmt->fetchAll(PDO::FETCH_ASSOC);
    
            if ($getSuccess) {
                foreach ($getSuccess as $customerRequest) {
                    $customerRequests[] = $customerRequest;
                }
            }
        }
        return $customerRequests;
    } catch (Exception $e) {
        $pdo->rollback();
        throw new Exception('Get all customer requests by approve token query failed. Error: ' . $e->getMessage());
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
        $read_query = 'SELECT * FROM schedule;';
        $stmt = $pdo->prepare($read_query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch bookings query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Gets all customer requests by the given approve token.
 *
 * @param object $pdo The PDO object.
 * @param string $approveToken The approve token.
 *
 * @return array An array containing the customer requests data, or an empty array if no customer requests are found.
 *
 * @throws Exception If the customer requests query fails.
 */
function getCustomerBookingById(object $pdo): array {
    try {
        $read_query = 'SELECT * FROM bookings;';
        $stmt = $pdo->prepare($read_query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch bookings query failed. Error: ' . $e->getMessage());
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
        throw new Exception('Fetch bookings data failed. Error: ' . $e->getMessage());
    }
}

/**
 * Archive the deleted booking.
 *
 * @param object $pdo The database connection.
 * @param int $booking_id The booking ID to archive.
 * @param string $event_name The event name.
 * @param string $event_type The event type.
 * @param string $organization The organization.
 * @param string $description The event description.
 * @param string $venue_name The venue name.
 * @param string $event_started The event start date and time.
 * @param string $event_ended The event end date and time.
 * @param string $booked_by The user who booked the event.
 * @param string $role The user's role.
 * 
 * @return bool Return true if booking archive was successful, otherwise return false.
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
        // Start a transaction.
        $pdo->beginTransaction();
        
        // Insert the booking into the archive_bookings table.
        $insert_query = <<<'SQL'
            INSERT INTO archive_bookings (event_name, event_type, organization, description, venue_name, event_started, event_ended, bookedBy, role)
            VALUES (:event_name, :event_type, :organization, :description, :venue_name, :event_started, :event_ended, :bookedBy, :role);
        SQL;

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

        // Delete the booking from the bookings table.
        $delete_query = 'DELETE FROM bookings WHERE booking_id = :booking_id;';
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $stmt->execute();

        // Commit the transaction.
        $pdo->commit();

        return true;
    } catch (Exception $e) {
        // Rollback the transaction in case of an error.
        $pdo->rollBack();
        throw new Exception('Archive booking query failed. Error: ' . $e->getMessage());
    }
}

// Fetch bookings row from the database.
function getBookingsRow(object $pdo, int $id): string {
    try {
        $get_query = 'SELECT * FROM schedule WHERE schedule_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Archive booking query failed. Error: ' . $e->getMessage());
    }
}