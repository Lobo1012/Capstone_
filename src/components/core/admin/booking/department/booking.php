<?php

declare(strict_types=1);

// Serialize an array of selected equipments into a comma-separated string.
function serializeSelectedEquipments(array $selected_equipments): string {
    $serialized_equipments = implode(',', $selected_equipments);
    return $serialized_equipments;
}

// Create approval request.
function createBooking(object $pdo, int $departmentRequest_id, int $department_id, string $reference_number): bool {

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $transaction_date = $date_time->format('Y-m-d H:i:s');

    try {
        $insert_query = <<<'SQL'
            INSERT INTO bookings (deptRequest_id, department_id, book_ref_number, transaction_date)
            VALUES (:deptRequest_id, :department_id, :book_ref_number, :transaction_date);
        SQL;

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':deptRequest_id',  $departmentRequest_id, PDO::PARAM_INT);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $stmt->bindParam(':book_ref_number', $reference_number, PDO::PARAM_STR);
        $stmt->bindParam(':transaction_date', $transaction_date, PDO::PARAM_STR);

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
        $status = 'scheduled';
        // Insert booking schedule.
        $insert_query = <<<'SQL'
            INSERT INTO schedule (booking_id, event_name, organization, description, event_type, venue_name, event_started, event_ended, bookedBy, status, role)
            VALUES (:booking_id, :event_name, :organization, :description, :event_type, :venue_name, :event_started, :event_ended, :bookedBy, :schedule_status, :role);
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
        $insert_stmt->bindParam(':schedule_status', $status, PDO::PARAM_STR);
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

function getDepartmentBookings(object $pdo): array {
    $role = 'department-head';
    
    try {
        $get_query = 'SELECT bookings.*, department_users.first_name, department_users.last_name, department_users.department_name, department_requests.event_name,
        department_requests.organization, department_requests.description, department_requests.event_type,
        department_requests.venue_name, department_requests.event_started, department_requests.event_ended,
        department_requests.equipments,  department_requests.time_requested,  department_requests.approver_id    
        FROM bookings
        INNER JOIN department_users ON bookings.department_id = department_users.department_id
        INNER JOIN department_requests ON bookings.deptRequest_id = department_requests.request_id WHERE bookings.role = :role;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department booking failed. Error: ' . $e->getMessage());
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

function getDepartmentTransactionRow(object $pdo, int $id): string {
    try {
        $get_query = <<<'SQL'
            SELECT bookings.*, department_users.first_name, department_users.last_name, department_users.department_name, 
            department_requests.event_name, department_requests.organization, department_requests.description, department_requests.equipments,
            department_requests.event_type, department_requests.venue_name, department_requests.event_started, 
            department_requests.event_ended, department_requests.time_requested, department_requests.approver_id    
            FROM bookings
            INNER JOIN department_users ON bookings.department_id = department_users.department_id
            INNER JOIN department_requests ON bookings.deptRequest_id = department_requests.request_id 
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
        throw new Exception('Get department booking row failed. Error: ' . $e->getMessage());
    }
}

// Get department full name.
function getDepartmentName(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM department_users WHERE department_id = :department_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':department_id', $department_id);

        if ($stmt->execute()) {
            $department = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($department) {
                return $department['first_name'] . ' ' . $department['last_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get department name failed. Error: ' . $e->getMessage());
    }
}

// Gets department email.
function getDepartmentEmail(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT email FROM department_users WHERE department_id = :department_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':department_id', $department_id);

        if ($stmt->execute()) {
            $department = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($department) {
                return $department['email'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get department email failed. Error: ' . $e->getMessage());
    }
}
function scheduleDepartmentBooking(PDO $pdo, int $schedule_id): bool
{
    
    $new_status = 'scheduled';

    try {
        $updateBookingsQuery = "UPDATE bookings SET  status = :booking_status WHERE booking_id = :schedule_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :schedule_id";

        $pdo->beginTransaction();

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':schedule_id', $schedule_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':schedule_id', $schedule_id, PDO::PARAM_INT);
        $updateSchedulesStatement->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);

        $updateBookingsSuccess = $updateBookingsStatement->execute();
        $updateSchedulesSuccess = $updateSchedulesStatement->execute();

        if ($updateBookingsSuccess && $updateSchedulesSuccess) {
            $pdo->commit();
            return true;
        } else {
            $pdo->rollBack();
            return false;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Mark as "Scheduled" Department booking failed. Error: ' . $e->getMessage());
    }
}

function unscheduleDepartmentBooking(PDO $pdo, int $unschedule_id): bool
{
    $new_status = 'unscheduled';

    try {
        $updateBookingsQuery = "UPDATE bookings SET status = :booking_status WHERE booking_id = :unschedule_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :unschedule_id";

        $pdo->beginTransaction();

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':unschedule_id', $unschedule_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':unschedule_id', $unschedule_id, PDO::PARAM_INT);
        $updateSchedulesStatement->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);

        $updateBookingsSuccess = $updateBookingsStatement->execute();
        $updateSchedulesSuccess = $updateSchedulesStatement->execute();

        if ($updateBookingsSuccess && $updateSchedulesSuccess) {
            $pdo->commit();
            return true;
        } else {
            $pdo->rollBack();
            return false;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Mark as "unscheduled" Department booking failed. Error: ' . $e->getMessage());
    }
}

function cancelledDepartmentBooking(PDO $pdo, int $cancelled_id): bool
{
    $new_status = 'cancelled';

    try {
        $updateBookingsQuery = "UPDATE bookings SET status = :booking_status WHERE booking_id = :cancelled_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :cancelled_id";

        $pdo->beginTransaction();

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':cancelled_id', $cancelled_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':cancelled_id', $cancelled_id, PDO::PARAM_INT);
        $updateSchedulesStatement->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);

        $updateBookingsSuccess = $updateBookingsStatement->execute();
        $updateSchedulesSuccess = $updateSchedulesStatement->execute();

        if ($updateBookingsSuccess && $updateSchedulesSuccess) {
            $pdo->commit();
            return true;
        } else {
            $pdo->rollBack();
            return false;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Mark as cancelled department booking failed. Error: ' . $e->getMessage());
    }
}

function deleteDepartmentBooking(PDO $pdo, int $delete_id): bool
{
    try {
        $pdo->beginTransaction();

        // Delete all schedules related to the booking
        $deleteSchedulesQuery = "DELETE FROM schedule WHERE booking_id = :delete_id";
        $deleteSchedulesStatement = $pdo->prepare($deleteSchedulesQuery);
        $deleteSchedulesStatement->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
        $deleteSchedulesStatement->execute();

        // Delete the booking itself
        $deleteBookingsQuery = "DELETE FROM bookings WHERE booking_id = :delete_id";
        $deleteBookingsStatement = $pdo->prepare($deleteBookingsQuery);
        $deleteBookingsStatement->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
        $deleteBookingsStatement->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Delete Department booking failed. Error: ' . $e->getMessage());
    }
}


function getDepartmentType(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT department_name FROM department_users WHERE department_id = :department_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':department_id', $department_id);

        if ($stmt->execute()) {
            $department = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($department) {
                return $department['department_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get department name failed. Error: ' . $e->getMessage());
    }
}


// Function to insert customer notification into the database
function insertNotification($pdo, $department_id, $notification_type, $notification_message) {

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $created_at = $date_time->format('Y-m-d H:i:s');

    $sql = "INSERT INTO notifications (department_id, notification_type, notification_message, created_at) VALUES (:department_id, :notification_type, :notification_message, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':department_id', $department_id);
    $stmt->bindParam(':notification_type', $notification_type);
    $stmt->bindParam(':notification_message', $notification_message);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->execute();
}

// Function to insert approver notification into the database
function insertApproverNotification($pdo, $notification_type, $notification_message) {
    
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $created_at = $date_time->format('Y-m-d H:i:s');

    $sql = "INSERT INTO approver_notifications (notification_type, notification_message, created_at) VALUES (:notification_type, :notification_message, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':notification_type', $notification_type);
    $stmt->bindParam(':notification_message', $notification_message);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->execute();
};

// Function to insert admin notification into the database
function insertAdminNotification($pdo, $notif_type, $notif_message) {
        
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $created_at = $date_time->format('Y-m-d H:i:s');

    $sql = "INSERT INTO admin_notifications (notification_type, notification_message, created_at) VALUES (:notif_type, :notif_message, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':notif_type', $notif_type);
    $stmt->bindParam(':notif_message', $notif_message);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->execute();
}

function editDepartmentBooking(object $pdo, int $booking_id, int $request_id, string $event_started, string $event_ended): bool {
    $updated = false;

    // Update department_requests table
    $updateRequestQuery = "UPDATE department_requests SET event_started = :event_started,
                        event_ended = :event_ended WHERE request_id = :request_id";

    $updateRequestStmt = $pdo->prepare($updateRequestQuery);
    $updateRequestStmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
    $updateRequestStmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
    $updateRequestStmt->bindParam(':request_id', $request_id, PDO::PARAM_INT);
    $updateRequestStmt->execute();

    // Update schedule table
    $updateScheduleQuery = "UPDATE schedule SET event_started = :event_started, event_ended = :event_ended
                            WHERE booking_id = :booking_id";

    $updateScheduleStmt = $pdo->prepare($updateScheduleQuery);
    $updateScheduleStmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
    $updateScheduleStmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
    $updateScheduleStmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
    $updateScheduleStmt->execute();

    if ($updateRequestStmt->rowCount() > 0 && $updateScheduleStmt->rowCount() > 0) {
        $updated = true;
    }

    return $updated;
}

function generate_reference_number($pdo) {
    try {
        // Generate a random 10-digit number as a string to ensure compatibility with str_pad
        $random_number_str = strval(mt_rand(1, 9999999999));

        // Pad the string with leading zeros to guarantee a 10-digit length
        $random_number = str_pad($random_number_str, 10, '0', STR_PAD_LEFT);

        // Check if the generated reference number already exists in the database
        $sql = "SELECT COUNT(*) FROM bookings WHERE book_ref_number = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$random_number]);
        $exists = (int)$stmt->fetchColumn();

        // If the number already exists, recursively call this function to generate a new one
        if ($exists > 0) {
            return generate_reference_number($pdo);
        }

        return $random_number;  // Return the unique reference number
    } catch (PDOException $e) {
        // Handle potential database errors gracefully
        echo "Error: " . $e->getMessage();
        return "";  // Return an empty string to indicate an error
    }
}

