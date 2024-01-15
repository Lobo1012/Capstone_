<?php

declare(strict_types=1);

// Update department booking and schedule.
function updateDepartmentBooking(
    object $pdo, 
    string $new_venue, 
    string $start_date, 
    string $end_date, 
    string $start_time, 
    string $end_time, 
    int $id,
    string $total_days,
    string $duration_hour
): bool {
    try {
        $pdo->beginTransaction();

        date_default_timezone_set('Asia/Manila');
        $date_time = new DateTime();
        $created_at = $date_time->format('Y-m-d H:i:s');

        $booking_query = <<<'SQL'
            UPDATE bookings 
            SET venue_name = :venue_name, 
                start_date = :start_date, 
                end_date = :end_date, 
                start_time = :start_time, 
                end_time = :end_time, 
                total_days = :total_days, 
                event_duration = :duration_hour, 
                transaction_date = :transaction_date
            WHERE booking_id = :id;
        SQL;

        $booking_stmt = $pdo->prepare($booking_query);
        $booking_stmt->bindParam(':venue_name', $new_venue, PDO::PARAM_STR);
        $booking_stmt->bindParam(':start_date', $start_date, PDO::PARAM_STR);
        $booking_stmt->bindParam(':end_date', $end_date, PDO::PARAM_STR);
        $booking_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
        $booking_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
        $booking_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $booking_stmt->bindParam(':total_days', $total_days, PDO::PARAM_STR);
        $booking_stmt->bindParam(':duration_hour', $duration_hour, PDO::PARAM_STR);
        $booking_stmt->bindParam(':transaction_date', $created_at, PDO::PARAM_STR);
        $booking_stmt->execute();

        $schedule_query = <<<'SQL'
            UPDATE schedule 
            SET venue_name = :venue_name, 
                start_date = :start_date, 
                end_date = :end_date, 
                start_time = :start_time, 
                end_time = :end_time, 
                date_scheduled = :date_scheduled
            WHERE booking_id = :id;
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_query);
        $schedule_stmt->bindParam(':venue_name', $new_venue, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':start_date', $start_date, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':end_date', $end_date, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':date_scheduled', $created_at, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Check both conditions for booking and schedule updates
        if ($booking_stmt->rowCount() > 0 && $schedule_stmt->execute() && $schedule_stmt->rowCount() > 0) {
            $pdo->commit();
            return true;
        }
        
        return false;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update department booking and schedule failed. Error: ' . $e->getMessage());
    }
}

// Cancel department booking and schedule.
function cancelDepartmentBooking(object $pdo, int $id): bool {
    try {
        $pdo->beginTransaction();

        $new_status = 'cancelled';

        $booking_query = <<<'SQL'
            UPDATE bookings 
            SET status = :status
            WHERE booking_id = :id;
        SQL;

        $booking_stmt = $pdo->prepare($booking_query);
        $booking_stmt->bindParam(':status', $new_status, PDO::PARAM_STR);
        $booking_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $booking_stmt->execute();

        $schedule_query = <<<'SQL'
            UPDATE schedule 
            SET status = :status   
            WHERE booking_id = :id;
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_query);
        $schedule_stmt->bindParam(':status', $new_status, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':id', $id, PDO::PARAM_INT);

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

// Delete department booking and schedule.
function deleteDepartmentBooking(object $pdo, int $id): bool {
    try {
        $pdo->beginTransaction();

        $schedule_query = <<<'SQL'
            DELETE FROM schedule 
            WHERE booking_id = :id;
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_query);
        $schedule_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $schedule_stmt->execute();

        $booking_query = <<<'SQL'
            DELETE FROM bookings
            WHERE booking_id = :id;
        SQL;

        $booking_stmt = $pdo->prepare($booking_query);
        $booking_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $booking_stmt->execute();

        // Check if both the booking and schedule deletions were successful
        if ($booking_stmt->rowCount() > 0 && $schedule_stmt->rowCount() > 0) {
            $pdo->commit();
            return true;
        }
        
        return false;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Delete department booking and schedule failed. Error: ' . $e->getMessage());
    }
}

// Get department booking event name.
function getEventName(object $pdo, int $id): ?string {
    try {
        $get_query = <<<'SQL'
            SELECT event_name 
            FROM bookings
            WHERE booking_id = :id;
        SQL;
    
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['event_name'] ?? null;
    } catch (Exception $e) {
        throw new Exception('Fetch department booking event name failed. Error: ' . $e->getMessage());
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