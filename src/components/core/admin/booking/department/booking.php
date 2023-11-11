<?php

declare(strict_types=1);

// Serialize an array of selected equipments into a comma-separated string.
function serializeSelectedEquipments(array $selected_equipments): string {
    $serialized_equipments = implode(',', $selected_equipments);
    return $serialized_equipments;
}

// Create approval request.
function createBooking(object $pdo, int $departmentRequest_id, int $department_id): bool {
    try {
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
        throw new Exception('Create department booking failed. Error: ' . $e->getMessage());
    }
}

// Deletes the approve token for the department request with the given ID.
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
        throw new Exception('Delete department approve token failed. Error: ' . $e->getMessage());
    }
}

// Creates a booking schedule for the given booking ID.
function createBookingSchedule(
    object $pdo,
    int $booking_id,
    string $event_name,
    string $organization,
    string $description,
    string $event_type,
    string $venue_name,
    string $event_started,
    string $event_ended,
    string $booked_by,
    string $role
): bool {
    try {
        $pdo->beginTransaction();

        // Insert booking schedule.
        $insert_query = <<<'SQL'
            INSERT INTO schedule (booking_id, event_name, organization, description, event_type, venue_name, event_started, event_ended, bookedBy, role)
            VALUES (:booking_id, :event_name, :organization, :description, :event_type, :venue_name, :event_started, :event_ended, :bookedBy, :role);
        SQL;

        $insert_stmt = $pdo->prepare($insert_query);
        $insert_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $insert_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $insert_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $insert_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
        $insert_stmt->bindParam(':bookedBy', $booked_by, PDO::PARAM_STR);
        $insert_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $insert_stmt->execute();
        
        $status = 'scheduled';

        // Update the status of the booking to 'scheduled'
        $update_query = 'UPDATE bookings SET status = :status WHERE booking_id = :booking_id';

        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $update_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $update_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Create department booking scheduleFailed. Error: ' . $e->getMessage());
    }
}

// Updates the equipment for the booking with the given ID.
function updateBookingEquipment(object $pdo, int $id, string $serializedEquipments): bool {
    try {
        $insert_query = 'UPDATE bookings SET equipments= :equipments WHERE booking_id = :booking_id;';

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':equipments', $serializedEquipments, PDO::PARAM_STR);
        $stmt->bindParam(':booking_id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    } catch (Exception $e) {
        throw new Exception('Update department booking equipment failed. Error: ' . $e->getMessage());
    }
}
    
// Gets all department requests by the given approve token.
function getAllDepartmentRequestsByApproveToken(object $pdo, string $approve_token): array {
    try {
        $departmentRequests = [];
    
        // Get all department requests with the given approve token
        $getQuery = 'SELECT * FROM department_requests WHERE approve_token = :approve_token';
    
       $stmt = $pdo->prepare($getQuery);
       $stmt->bindParam(':approve_token', $approve_token);
    
        if ($stmt->execute()) {
            $getSuccess =$stmt->fetchAll(PDO::FETCH_ASSOC);
    
            if ($getSuccess) {
                foreach ($getSuccess as $departmentRequest) {
                    $departmentRequests[] = $departmentRequest;
                }
            }
        }
        return $departmentRequests;
    } catch (Exception $e) {
        throw new Exception('Get all department requests by approve token failed. Error: ' . $e->getMessage());
    }
}

// Fetch booking.
function displayBookings(object $pdo): array {
    $role = "department-head";
    try {
        $get_query = 'SELECT * FROM schedule WHERE role = :role;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch department bookings failed. Error: ' . $e->getMessage());
    }
}

// Gets a department booking by its ID.
function getDepartmentBookingById(object $pdo): array {
    $department_id = $_SESSION['department_id'];
    
    try {
        $get_query = 'SELECT * FROM bookings WHERE department_id = :department_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $get_success = $stmt->execute();

        if ($get_success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department booking failed. Error: ' . $e->getMessage());
    }
}

// Gets a department request by its ID.
function getDepartmentRequestById(object $pdo, string $request_id): array {
    try {
        $get_query = 'SELECT * FROM department_requests WHERE request_id = :request_id;';
    
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':request_id', $request_id, PDO::PARAM_INT);
        $get_success = $stmt->execute();

        if ($get_success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department request failed. Error: ' . $e->getMessage());
    }
}

// Display bookings.
function displayDepartmentBookings(object $pdo): void {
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
        throw new Exception('Fetch department bookings data failed. Error: ' . $e->getMessage());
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
        // Start a transaction.
        $pdo->beginTransaction();
        
        // Insert the booking into the archive_bookings table.
        $insert_query = <<<'SQL'
            INSERT INTO archive_bookings (event_name, event_type, organization, description, venue_name, event_started, event_ended, bookedBy, role)
            VALUES (:event_name, :event_type, :organization, :description, :venue_name, :event_started, :event_ended, :bookedBy, :role);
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

        // Delete the booking from the bookings table.
        $delete_query = 'DELETE FROM bookings WHERE booking_id = :booking_id;';
        
        $delete_stmt = $pdo->prepare($delete_query);
        $delete_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $delete_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Archive department booking failed. Error: ' . $e->getMessage());
    }
}

// Fetch department's booking row.
function getDepartmentBookingRow(object $pdo, int $id): string {
    try {
        $get_query = <<<'SQL'
            SELECT bookings.*, department_requests.*
            FROM bookings
            INNER JOIN department_requests
            ON bookings.deptRequest_id = department_requests.request_id
            WHERE deptRequest_id = :id;
        SQL;


        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch department booking row failed. Error: ' . $e->getMessage());
    }
}