<?php

declare(strict_types=1);

// Create approval request.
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
        throw new Exception('Create booking failed. Error: ' . $e->getMessage());
    }
}

// Deletes the approve token for the customer request with the given ID.
function deleteApproveToken($pdo, int $customerRequest_id) {
    try {
        $update_query = 'UPDATE customer_requests SET approve_token = NULL WHERE request_id = :id';

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':id', $customerRequest_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete approve token Failed. Error: ' . $e->getMessage());
    }
}

// Gets all customer requests by the given approve token.
function getAllCustomerRequestsByApproveToken(object $pdo, string $approve_token): array {
    try {
        $customerRequests = [];
    
        $get_query = 'SELECT * FROM customer_requests WHERE approve_token = :approve_token';
    
        $getStmt = $pdo->prepare($get_query);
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
        throw new Exception('Get all customer requests by approve token failed. Error: ' . $e->getMessage());
    }
}
  
// Fetch bookings.
function displayBookings(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM schedule;';

        $stmt = $pdo->prepare($get_query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch bookings failed. Error: ' . $e->getMessage());
    }
}

// Gets all customer requests by the given approve token.
function getCustomerBookingById(object $pdo): array {
    try {
        $read_query = 'SELECT * FROM bookings;';

        $stmt = $pdo->prepare($read_query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch bookings failed. Error: ' . $e->getMessage());
    }
}

// Display bookings.
function displayUserBookings(object $pdo): void {
    foreach(displayBookings($pdo) as $booking) {
        echo '<tr>';
            echo '<td>' . htmlspecialchars($booking['event_name']) . '</td>';
            echo '<td>' . htmlspecialchars($booking['organization']) . '</td>';
            echo '<td>' . htmlspecialchars($booking['description']) . '</td>';
            echo '<td>' . htmlspecialchars($booking['venue_name']) . '</td>';
            echo '<td>' . htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_started']))) . '</td>';
            echo '<td>' . htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_ended']))) . '</td>';
        echo '</tr>';
    }
}

// Archive the deleted booking.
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
        $pdo->beginTransaction();
        
        $insert_query = <<<'SQL'
            INSERT INTO archive_bookings (event_name, event_type, organization, description, venue_name, event_started, event_ended, bookedBy, role)
            VALUES ( :event_name, :event_type, :organization, :description, :venue_name, :event_started, :event_ended, :bookedBy, :role);
        SQL;

        $insert_stmt = $pdo->prepare($insert_query);
        $insert_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $insert_stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $insert_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $insert_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
        $insert_stmt->bindParam(':bookedBy', $booked_by, PDO::PARAM_STR);
        $insert_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $insert_stmt->execute();

        $delete_query = <<<'SQL'
            DELETE FROM bookings
            WHERE booking_id = :booking_id;
        SQL;

        $delete_stmt = $pdo->prepare($delete_query);
        $delete_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $delete_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Archive booking failed. Error: ' . $e->getMessage());
    }
}

// Fetch bookings data.
function displayBookingsTable(object $pdo): void {
    foreach(displayBookings($pdo) as $booking) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($booking['schedule_id'])) .'</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($booking['event_name']) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($booking['venue_name']) . '</p></td>';
            // echo '<td><p class="small">' . htmlspecialchars($booking['bookedBy']) . '</p></td>';
            echo '<td>    
                <button class="btn btn-secondary btn-sm booking-details" data-id="' . $booking['schedule_id'] . '" title="Details"><i class="bi bi-search"></i></button>
                <button class="btn btn-danger btn-sm booking-delete" data-id="' . $booking['schedule_id'] . '" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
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