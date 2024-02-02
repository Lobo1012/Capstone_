<?php

declare(strict_types=1);

// Fetch bookings.
function displayBookings(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM bookings;';

        $stmt = $pdo->prepare($get_query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch bookings failed. Error: ' . $e->getMessage());
    }
}

// Fetch venue Id.
function getVenueIdbyName($pdo, $venue_name) {
    $stmt = $pdo->prepare("SELECT venue_id FROM venues WHERE venue_name = :venue_name");

    $stmt->bindParam(':venue_name', $venue_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result === null) {
        return 0;
    } else {
        return $result['venue_id'];
    }
}

// Fetch department bookings by ID.
function getDepartmentBookingById(object $pdo): array {
    $department_id = $_SESSION['department_id'];
    
    try {
        $get_query = 'SELECT * FROM bookings WHERE department_id = :department_id;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department booking failed. Error: ' . $e->getMessage());
    }
}

// Fetch department paid bookings.
function getdepartmentBookings(object $pdo): array {
    $role = 'department-head';
    
    try {
        $get_query = 'SELECT bookings.*, department_users.first_name, department_users.last_name, department_users.department_name    
        FROM bookings
        INNER JOIN department_users ON bookings.department_id = department_users.department_id
        WHERE bookings.role = :role;';
    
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

function getAllDeptCancelledBookings(object $pdo): array {
    $role = 'department-head';
    $status = 'cancelled';
    
    try {
        $get_query = 'SELECT bookings.*, department_users.first_name, department_users.last_name, department_users.department_name    
        FROM bookings
        INNER JOIN department_users ON bookings.department_id = department_users.department_id
        WHERE bookings.role = :role AND bookings.status = :status;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department booking failed. Error: ' . $e->getMessage());
    }
}
function getAllDeptOngoingBookings(object $pdo): array {
    $role = 'department-head';
    $status = 'ongoing';
    
    try {
        $get_query = 'SELECT bookings.*, department_users.first_name, department_users.last_name, department_users.department_name    
        FROM bookings
        INNER JOIN department_users ON bookings.department_id = department_users.department_id
        WHERE bookings.role = :role AND bookings.status = :status;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department booking failed. Error: ' . $e->getMessage());
    }
}

function getAllDeptEndedBookings(object $pdo): array {
    $role = 'department-head';
    $status = 'ended';
    
    try {
        $get_query = 'SELECT bookings.*, department_users.first_name, department_users.last_name, department_users.department_name    
        FROM bookings
        INNER JOIN department_users ON bookings.department_id = department_users.department_id
        WHERE bookings.role = :role AND bookings.status = :status;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department booking failed. Error: ' . $e->getMessage());
    }
}

function getAllDeptScheduledBookings(object $pdo): array {
    $role = 'department-head';
    $status = 'scheduled';
    
    try {
        $get_query = 'SELECT bookings.*, department_users.first_name, department_users.last_name, department_users.department_name    
        FROM bookings
        INNER JOIN department_users ON bookings.department_id = department_users.department_id
        WHERE bookings.role = :role AND bookings.status = :status;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department booking failed. Error: ' . $e->getMessage());
    }
}

// Display department bookings.
function displayDepartmentBookings(object $pdo): void {
    try {
        foreach(displayBookings($pdo) as $booking) {
            echo '<tr>';
                echo '<td>' . htmlspecialchars(ucfirst($booking['event_name'])) . '</td>';
                echo '<td>' . htmlspecialchars(ucfirst($booking['organization'])) . '</td>';
                echo '<td>' . htmlspecialchars(ucfirst($booking['description'])) . '</td>';
                echo '<td>' . htmlspecialchars(ucfirst($booking['venue_name'])) . '</td>';
                echo '<td>' . htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_started']))) . '</td>';
                echo '<td>' . htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_ended']))) . '</td>';
            echo '</tr>';
        }
    } catch (Exception $e) {
        throw new Exception('Fetch department bookings failed. Error: ' . $e->getMessage());
    }
}

// Get department role.
function getRole($pdo, $department_id) {
    $stmt = $pdo->prepare("SELECT role FROM department_users WHERE department_id = :department_id");
    $stmt->bindParam(':department_id', $department_id);

    if ($stmt->execute()) {
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['role'] ?? null;
    } else {
        throw new Exception("Failed to retrieve role");
    }
}

// Get the booking ID.
function getBookingId($pdo) {
    // Prepare the SQL query to find the maximum booking_id
    $stmt = $pdo->prepare("SELECT MAX(booking_id) AS max_booking_id FROM bookings");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result === null) {
        return 1;
    } else {
        return $result['max_booking_id'] + 1;
    }
}

// Create department booking schedule.
function createBookingSchedule(
    object $pdo,
    int $department_id,
    string $booking_id,
    string $event_name,
    string $organization,
    string $description,
    string $event_type,
    string $venue_name,
    string $date_started,
    string $date_ended,
    string $start_time,
    string $end_time,
    string $role,
    string $headcount,
    string $total_days,
    string $duration_hour,
    string $reference_number,
    string $qrIDText,
    string $prep_time,
    string $venue_id
): bool {
    try {
        $pdo->beginTransaction();

        date_default_timezone_set('Asia/Manila');
        $date_time = new DateTime();
        $created_at = $date_time->format('Y-m-d H:i:s');

        $status = 'scheduled';

        $insert_booking_query = <<<'SQL'
            INSERT INTO bookings (
                department_id,
                booking_id,
                event_name,
                organization,
                description,
                event_type,
                venue_name,
                start_date,
                end_date,
                start_time,
                end_time,
                total_days,
                event_duration,
                headcount,
                status,
                role,
                book_ref_number,
                qr_code, 
                transaction_date,
                preparation_time,
                venue_id
            )
            VALUES (
                :department_id,
                :booking_id,
                :event_name,
                :organization,
                :description,
                :event_type,
                :venue_name,
                :start_date,
                :end_date,
                :start_time,
                :end_time,
                :total_days,
                :duration_hour,
                :headcount,
                :status,
                :role,
                :book_ref_number,
                :qr_code, 
                :transaction_date,
                :preparation_time,
                :venue_id
            );
        SQL;

        $booking_stmt = $pdo->prepare($insert_booking_query);
        $booking_stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $booking_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_STR);
        $booking_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $booking_stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $booking_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $booking_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $booking_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $booking_stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
        $booking_stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
        $booking_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
        $booking_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
        $booking_stmt->bindParam(':total_days', $total_days, PDO::PARAM_STR);
        $booking_stmt->bindParam(':duration_hour', $duration_hour, PDO::PARAM_STR);
        $booking_stmt->bindParam(':headcount', $headcount, PDO::PARAM_STR);
        $booking_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $booking_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $booking_stmt->bindParam(':book_ref_number', $reference_number, PDO::PARAM_STR);
        $booking_stmt->bindParam(':qr_code', $qrIDText, PDO::PARAM_STR);
        $booking_stmt->bindParam(':transaction_date', $created_at, PDO::PARAM_STR);
        $booking_stmt->bindParam(':preparation_time', $prep_time, PDO::PARAM_STR);
        $booking_stmt->bindParam(':venue_id', $venue_id, PDO::PARAM_STR);
        $booking_stmt->execute();
        
        $schedule_insert_query = <<<'SQL'
            INSERT INTO schedule (
                booking_id,
                event_name,
                organization,
                description,
                event_type,
                venue_name,
                start_date,
                end_date,
                start_time,
                end_time,
                status,
                role, 
                date_scheduled,
                preparation_time
            )
            VALUES (
                :book_id,
                :name_event,
                :org,
                :desc,
                :eventype,
                :venue,
                :sdate,
                :edate,
                :stime,
                :etime,
                :stat,
                :event_role, 
                :date_scheduled,
                :preparation_time
            );
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_insert_query);
        $schedule_stmt->bindParam(':book_id', $booking_id, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':name_event', $event_name, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':org', $organization, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':desc', $description, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':eventype', $event_type, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':venue', $venue_name, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':sdate', $date_started, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':edate', $date_ended, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':stime', $start_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':etime', $end_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':stat', $status, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':event_role', $role, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':date_scheduled', $created_at, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':preparation_time', $prep_time, PDO::PARAM_STR);
        $schedule_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Create booking schedule failed. Error: ' . $e->getMessage());
    }
}

// Fetch department scheduled bookings.
function getDepartmentScheduledBookings(object $pdo): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.department_id = :department_id
            AND (b.status = 'scheduled' OR b.status = 'ongoing');
        SQL;

        $department_id = $_SESSION['department_id'];

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    } catch (Exception $e) {
        throw new Exception('Error fetching department scheduled bookings: ' . $e->getMessage());
    }
}

// Fetch department pending bookings.
function getDepartmentPendingBookings(object $pdo): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.department_id = :department_id
              AND b.status = 'pending';
        SQL;

        $department_id = $_SESSION['department_id'];

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    } catch (Exception $e) {
        throw new Exception('Error fetching department pending bookings: ' . $e->getMessage());
    }
}

// Fetch department pending bookings.
function getDepartmentEndedBookings(object $pdo): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.department_id = :department_id
              AND b.status = 'ended';
        SQL;

        $department_id = $_SESSION['department_id'];

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    } catch (Exception $e) {
        throw new Exception('Error fetching department ended bookings: ' . $e->getMessage());
    }
}

// Fetch department cancelled bookings.
function getDepartmentCancelledBookings(object $pdo): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.department_id = :department_id
              AND b.status = 'cancelled';
        SQL;

        $department_id = $_SESSION['department_id'];

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    } catch (Exception $e) {
        throw new Exception('Error fetching department cancelled bookings: ' . $e->getMessage());
    }
}

// Fetch booking data.
function getBookingData(object $pdo, int $id): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.booking_id = :booking_id;
        SQL;

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':booking_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Error fetching booking data: ' . $e->getMessage());
    }
}

// Get admin full name.
function getAdminUsername(object $pdo, int $admin_id): string {
    try {
        $get_query = 'SELECT username FROM admin WHERE admin_id = :admin_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':admin_id', $admin_id);

        if ($stmt->execute()) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($admin) {
                return $admin['username'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get admin name failed. Error: ' . $e->getMessage());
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

// Get cashier full name.
function getCashierName(object $pdo, int $cashier_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM cashiers WHERE cashier_id = :cashier_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':cashier_id', $cashier_id);

        if ($stmt->execute()) {
            $cashier = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($cashier) {
                return $cashier['first_name'] . ' ' . $cashier['last_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get cashier name failed. Error: ' . $e->getMessage());
    }
}

// Get department email.
function getDepartmentEmail(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT email FROM departments WHERE department_id = :department_id;';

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

// Cancell department booking.
function cancelledCustomerBooking(object $pdo, int $cancelled_id): bool {
    $new_status = 'cancelled';

    try {
        $pdo->beginTransaction();

        $update_booking_query = 'UPDATE bookings SET status = :booking_status WHERE booking_id = :cancelled_id';
        $booking_stmt = $pdo->prepare($update_booking_query);
        $booking_stmt->bindParam(':cancelled_id', $cancelled_id, PDO::PARAM_INT);
        $booking_stmt->bindParam(':booking_status', $new_status, PDO::PARAM_STR);
        $update_booking_success = $booking_stmt->execute();

        $update_schedule_query = 'UPDATE schedule SET status = :schedule_status WHERE booking_id = :cancelled_id';
        $schedule_stmt = $pdo->prepare($update_schedule_query);
        $schedule_stmt->bindParam(':cancelled_id', $cancelled_id, PDO::PARAM_INT);
        $schedule_stmt->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);
        $update_schedule_success = $schedule_stmt->execute();

        if ($update_booking_success && $update_schedule_success) {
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

// Delete department booking.
function deleteDepartmentBooking(object $pdo, int $delete_id): bool {
    try {
        $pdo->beginTransaction();

        // Delete all schedules related to the booking.
        $delete_schedule_query = 'DELETE FROM schedule WHERE booking_id = :delete_id';
        $schedule_stmt = $pdo->prepare($delete_schedule_query);
        $schedule_stmt->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
        $schedule_stmt->execute();

        // Delete the booking itself.
        $deleteBookingsQuery = 'DELETE FROM bookings WHERE booking_id = :delete_id';
        $booking_stmt = $pdo->prepare($deleteBookingsQuery);
        $booking_stmt->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
        $booking_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Delete department booking failed. Error: ' . $e->getMessage());
    }
}

// Schedule department booking.
function scheduleDepartmentBooking(object $pdo, int $schedule_id): bool {
    $new_status = 'scheduled';

    try {
        $pdo->beginTransaction();

        $update_booking_query = 'UPDATE bookings SET  status = :booking_status WHERE booking_id = :schedule_id';
        $booking_stmt = $pdo->prepare($update_booking_query);
        $booking_stmt->bindParam(':schedule_id', $schedule_id, PDO::PARAM_INT);
        $booking_stmt->bindParam(':booking_status', $new_status, PDO::PARAM_STR);
        $update_booking_success = $booking_stmt->execute();
        
        $update_schedule_query = 'UPDATE schedule SET status = :schedule_status WHERE booking_id = :schedule_id';
        $schedule_stmt = $pdo->prepare($update_schedule_query);
        $schedule_stmt->bindParam(':schedule_id', $schedule_id, PDO::PARAM_INT);
        $schedule_stmt->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);
        $update_schedule_success = $schedule_stmt->execute();

        if ($update_booking_success && $update_schedule_success) {
            $pdo->commit();
            return true;
        } else {
            $pdo->rollBack();
            return false;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Mark as Scheduled for Department booking failed. Error: ' . $e->getMessage());
    }
}

// Cancel department booking and schedule.
function cancelDepartmentBooking(object $pdo, int $booking_id): bool {
    try {
        $pdo->beginTransaction();

        $new_status = 'cancelled';

        $booking_query = <<<'SQL'
            UPDATE bookings 
            SET status = :status
            WHERE booking_id = :booking_id;
        SQL;

        $booking_stmt = $pdo->prepare($booking_query);
        $booking_stmt->bindParam(':status', $new_status, PDO::PARAM_STR);
        $booking_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $booking_stmt->execute();

        $schedule_query = <<<'SQL'
            UPDATE schedule 
            SET status = :status   
            WHERE schedule_id = :booking_id;
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_query);
        $schedule_stmt->bindParam(':status', $new_status, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);

        // Check both conditions for booking and schedule updates
        if ($booking_stmt->rowCount() > 0 && $schedule_stmt->execute() && $schedule_stmt->rowCount() > 0) {
            $pdo->commit();
            return true;
        }
        
        return false;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Cancel department booking and schedule failed. Error: ' . $e->getMessage());
    }
}


// Function to insert department notification into the database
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

// Fetch department's booking row.
function getDepartmentBookingRow(object $pdo, int $id): string {
    try {
        $get_query = <<<'SQL'
            SELECT bookings.*, department_users.first_name, department_users.last_name, department_users.department_name  
            FROM bookings
            INNER JOIN department_users ON bookings.department_id = department_users.department_id
            WHERE booking_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Fetch only one row (assuming a unique booking_id)
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Format dates and times as needed
            $row['startdate'] = $row['start_date'] . ' ' . $row['start_time'];
            $row['enddate'] = $row['end_date'] . ' ' . $row['end_time'];
            $row['sdate'] = date('F d, Y', strtotime($row['start_date']));
            $row['edate'] = date('F d, Y', strtotime($row['end_date']));
            $row['stime'] = date('h:i A', strtotime($row['start_time']));
            $row['etime'] = date('h:i A', strtotime($row['end_time']));
            $row['time'] = $row['stime'] . ' - ' . $row['etime'];

            return json_encode($row);
        } else {
            return ''; // Or consider returning a more informative response
        }
    } catch (Exception $e) {
        throw new Exception('Get department booking row failed. Error: ' . $e->getMessage());
    }
}

// Department transaction row.
function getDepartmentTransactionRow(object $pdo, int $id): string {
    try {
        $get_query = <<<'SQL'
            SELECT bookings.*, department_users.first_name, department_users.last_name, department_users.department_name  
            FROM bookings
            INNER JOIN department_users ON bookings.department_id = department_users.department_id
            WHERE booking_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Fetch only one row (assuming a unique booking_id)
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Format dates and times as needed
            $row['startdate'] = $row['start_date'] . ' ' . $row['start_time'];
            $row['enddate'] = $row['end_date'] . ' ' . $row['end_time'];
            $row['sdate'] = date('F d, Y', strtotime($row['start_date']));
            $row['edate'] = date('F d, Y', strtotime($row['end_date']));
            $row['stime'] = date('h:i A', strtotime($row['start_time']));
            $row['etime'] = date('h:i A', strtotime($row['end_time']));
            $row['time'] = $row['stime'] . ' - ' . $row['etime'];

            return json_encode($row);
        } else {
            return ''; // Or consider returning a more informative response
        }
    } catch (Exception $e) {
        throw new Exception('Get department booking row failed. Error: ' . $e->getMessage());
    }
}

// Function generate referende number.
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
        
        if ($exists > 0) {
            return generate_reference_number($pdo);
        }

        return $random_number;
    } catch (PDOException $e) {
        throw new Exception('Generate booking reference number failed. Error: ' . $e->getMessage());
    }
}

// Function to reject conflicting department and customer request.
function cancelCustomerUnpaidBookings(
    object $pdo, string $venue_name, string $date_started, string $date_ended,
    string $start_time, string $end_time, int $booking_id
): bool {
    try {
    
        // Get the starting datetime and venue of the approved request for customer
        $customer_query = <<<'SQL'
            SELECT start_date, end_date, start_time, end_time, venue_name
            FROM bookings
            WHERE booking_id = :booking_id;
            SQL;
        
            $customer_stmt = $pdo->prepare($customer_query);
            $customer_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
            $customer_stmt->execute();
            $customer_result = $customer_stmt->fetch(PDO::FETCH_ASSOC);
            $customer_stmt->closeCursor();
        
            if ($customer_result) {
            // Reject requests with the same venue and datetime conflict for department
            $schedule_update_query = <<<'SQL'
                UPDATE schedule
                SET status = 'cancelled'
                WHERE venue_name = :venue_name AND status = 'pending'
                AND ((start_date <= :end_date AND end_date >= :start_date)
                OR (start_date <= :start_date AND end_date >= :end_date))
                AND ((start_time <= :end_time AND end_time >= :start_time)
                OR (start_time <= :start_time AND end_time >= :end_time))
                AND booking_id != :booking_id;
            SQL;
        
            $schedule_update_stmt = $pdo->prepare($schedule_update_query);
            $schedule_update_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
            $schedule_update_stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
            $schedule_update_stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
            $schedule_update_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
            $schedule_update_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
            $schedule_update_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        
            // Reject requests with the same venue and datetime conflict for customer
            $customer_update_query = <<<'SQL'
                UPDATE bookings
                SET status = 'cancelled', paymentStatus = 'failed'
                WHERE venue_name = :venue_name AND status = 'pending'
                AND ((start_date <= :end_date AND end_date >= :start_date)
                OR (start_date <= :start_date AND end_date >= :end_date))
                AND ((start_time <= :end_time AND end_time >= :start_time)
                OR (start_time <= :start_time AND end_time >= :end_time))
                AND booking_id != :booking_id;
            SQL;
        
            $customer_update_stmt = $pdo->prepare($customer_update_query);
            $customer_update_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
            $customer_update_stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
            $customer_update_stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
            $customer_update_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
            $customer_update_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
            $customer_update_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);

            // Execute both statements
            $schedule_update_success = $schedule_update_stmt->execute();
            $customer_update_success = $customer_update_stmt->execute();
        
            // Return true only if both updates were successful
            return $schedule_update_success && $customer_update_success;
            }
        
            return false;
        } catch (Exception $e) {
            throw new Exception('Update status to cancel failed. Error: ' . $e->getMessage());
        }
}
