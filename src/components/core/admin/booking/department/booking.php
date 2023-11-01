<?php

declare(strict_types=1);

/**
 * Serialize an array of selected equipments into a comma-separated string.
 *
 * @param array $selected_equipments An array of selected equipments to be serialized.
 * @return string The serialized string containing selected equipments separated by commas.
 */
function serializeSelectedEquipments(array $selected_equipments): string {
    $serialized_equipments = implode(',', $selected_equipments);
    return $serialized_equipments;
}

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
    int $departmentRequest_id,
    int $department_id
): bool {
    try {
        // Heredoc syntax
        $insert_query = <<<'SQL'
            INSERT INTO bookings (deptRequest_id, department_id)
            VALUES (:deptRequest_id, :department_id);
        SQL;

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':deptRequest_id',  $departmentRequest_id, PDO::PARAM_INT);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create Booking Query Failed. Error: ' . $e->getMessage());
    }
}

function deleteApproveToken($pdo, int $departmentRequest_id) {
    try {
        $delete_query = 'UPDATE department_requests SET approve_token = NULL WHERE request_id = :departmentRequest_id';

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':departmentRequest_id', $departmentRequest_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
        return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete Approve Token Query Failed. Error: ' . $e->getMessage());
    }
}

function createBookingSchedule($pdo, $booking_id, $event_name,
    $organization, $description, $event_type, $venue_name,
    $event_started, $event_ended, $booked_by, $role): bool {

    // Prepare the SQL query
    $sql = "INSERT INTO schedule (booking_id, event_name,
        organization, description, event_type, venue_name,
        event_started, event_ended, bookedBy, role)
        VALUES (:booking_id, :event_name, :organization,
        :description, :event_type, :venue_name, :event_started,
        :event_ended, :bookedBy, :role)";

    // Create a prepared statement
    $stmt = $pdo->prepare($sql);

    // Bind the parameters
    $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
    $stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
    $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
    $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
    $stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
    $stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
    $stmt->bindParam(':bookedBy', $booked_by, PDO::PARAM_STR);
    $stmt->bindParam(':role', $role, PDO::PARAM_STR);

    // Try to execute the statement
    try {
        $stmt->execute();
        $status = 'scheduled';

        // Update the status of the booking to 'scheduled'
        $update_query = "UPDATE bookings SET status = :status WHERE booking_id = :booking_id";
        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $update_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $update_stmt->execute();

        return true;
    } catch (Exception $e) {
        // Catch any exceptions that are thrown
        return false;
    }
}





function updateBookingEquipment(object $pdo, int $id, string $serializedEquipments): bool {
    try {
        $stmt = $pdo->prepare('UPDATE bookings SET equipments= :equipments WHERE booking_id = :booking_id;');
        $stmt->bindParam(':equipments', $serializedEquipments, PDO::PARAM_STR);
        $stmt->bindParam(':booking_id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    } catch (Exception $e) {
        throw new Exception('Update Equipment Query Failed. Error: ' . $e->getMessage());
    }
}
    

function getAllDepartmentRequestsByApproveToken(object $pdo, string $approve_token): array {
    try {
        $departmentRequests = [];
    
        // Get all department requests with the given approve token
        $getQuery = 'SELECT * FROM department_requests WHERE approve_token = :approve_token';
    
        $getStmt = $pdo->prepare($getQuery);
        $getStmt->bindParam(':approve_token', $approve_token);
    
        if ($getStmt->execute()) {
            $getSuccess = $getStmt->fetchAll(PDO::FETCH_ASSOC);
    
            if ($getSuccess) {
            foreach ($getSuccess as $departmentRequest) {
                $departmentRequests[] = $departmentRequest;
            }
            }
        }
    
        return $departmentRequests;
    } catch (Exception $e) {
        $pdo->rollback();
        throw new Exception('Get all department requests by approve token query failed. Error: ' . $e->getMessage());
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


function getDepartmentBookingById(object $pdo): array {
    $status = 'pending';
    $department_id = $_SESSION['department_id'];
    
    try {
        $get_query = 'SELECT * FROM bookings WHERE department_id = :department_id AND status = :status;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get Department Booking query failed. Error: ' . $e->getMessage());
    }
}

function getDepartmentRequestById(object $pdo, string $request_id): array {
    
    try {
        $get_query = 'SELECT * FROM department_requests WHERE request_id = :request_id;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':request_id', $request_id, PDO::PARAM_INT);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department request query failed. Error: ' . $e->getMessage());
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