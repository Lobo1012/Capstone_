<?php

declare(strict_types=1);

// Get the school event ID.
function getSchoolEventId($pdo) {
    // Prepare the SQL query to find the maximum school_event_id.
    $stmt = $pdo->prepare("SELECT MAX(school_event_id) AS max_school_event_id FROM school_events;");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result === null) {
        return 1;
    } else {
        return $result['max_school_event_id'] + 1;
    }
}

// Create school event schedule.
function createSchoolEvent(
    object $pdo, 
    int $school_event_id, 
    string $event_name, 
    string $description, 
    string $event_type, 
    string $venue_name, 
    string $date_started, 
    string $date_ended, 
    string $start_time, 
    string $end_time, 
    string $total_days, 
    string $duration_hour, 
    string $reference_number,
    string $prep_time
): bool {

    try {
        $pdo->beginTransaction();

        $status = 'scheduled';
        $role = 'school';

        $school_event_insert = <<<'SQL'
            INSERT INTO school_events (
                school_event_id,
                event_name,
                description,
                event_type,
                venue_name,
                start_date,
                end_date,
                start_time,
                end_time,
                total_days,
                event_duration,
                book_ref_number,
                preparation_time
            )
            VALUES (
                :school_event_id,
                :event_name,
                :description,
                :event_type,
                :venue_name,
                :start_date,
                :end_date,
                :start_time,
                :end_time,
                :total_days,
                :duration_hour,
                :book_ref_number,
                :preparation_time
            );
        SQL;

        $school_event_stmt = $pdo->prepare($school_event_insert);
        $school_event_stmt->bindParam(':school_event_id', $school_event_id, PDO::PARAM_INT);
        $school_event_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $school_event_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $school_event_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $school_event_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $school_event_stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
        $school_event_stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
        $school_event_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
        $school_event_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
        $school_event_stmt->bindParam(':total_days', $total_days, PDO::PARAM_STR);
        $school_event_stmt->bindParam(':duration_hour', $duration_hour, PDO::PARAM_STR);
        $school_event_stmt->bindParam(':book_ref_number', $reference_number, PDO::PARAM_STR);
        $school_event_stmt->bindParam(':preparation_time', $prep_time, PDO::PARAM_STR);
        $school_event_stmt->execute();
        
        $schedule_insert = <<<'SQL'
            INSERT INTO schedule (
                school_event_id,
                event_name,
                description,
                event_type,
                venue_name,
                start_date,
                end_date,
                start_time,
                end_time,
                status,
                role,
                preparation_time
            )
            VALUES (
                :school_event_id,
                :event_name,
                :description,
                :event_type,
                :venue_name,
                :start_date,
                :end_date,
                :start_time,
                :end_time,
                :status,
                :role,
                :preparation_time
            );
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_insert);
        $schedule_stmt->bindParam(':school_event_id', $school_event_id, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':preparation_time', $prep_time, PDO::PARAM_STR);
        $schedule_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Create school event schedule failed. Error: ' . $e->getMessage());
    }
}

// Delete school event schedule.
function deleteSchoolEvent(object $pdo, int $delete_id): bool {
    try {
        $pdo->beginTransaction();

        // Delete all schedules related to the booking.
        $delete_schedule_query = 'DELETE FROM schedule WHERE school_event_id = :delete_id;';
        $schedule_stmt = $pdo->prepare($delete_schedule_query);
        $schedule_stmt->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
        $schedule_stmt->execute();

        // Delete the booking itself.
        $deleteBookingsQuery = 'DELETE FROM school_events WHERE school_event_id = :delete_id;';
        $booking_stmt = $pdo->prepare($deleteBookingsQuery);
        $booking_stmt->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
        $booking_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Delete School event schedule failed. Error: ' . $e->getMessage());
    }
}

// Update scheduled school event.
function updateScheduledSchoolEvent(object $pdo, int $schedule_id): bool {
    $new_status = 'scheduled';

    try {
        $pdo->beginTransaction();
        
        $update_schedule_query = 'UPDATE schedule SET status = :schedule_status WHERE school_event_id = :schedule_id;';
        $schedule_stmt = $pdo->prepare($update_schedule_query);
        $schedule_stmt->bindParam(':schedule_id', $schedule_id, PDO::PARAM_INT);
        $schedule_stmt->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);
        $update_schedule_success = $schedule_stmt->execute();

        $update_school_event_query = 'UPDATE school_events SET status = :school_event_status WHERE school_event_id = :schedule_id;';
        $school_event_stmt = $pdo->prepare($update_school_event_query );
        $school_event_stmt->bindParam(':schedule_id', $schedule_id, PDO::PARAM_INT);
        $school_event_stmt->bindParam(':school_event_status', $new_status, PDO::PARAM_STR);
        $update_school_event_success = $school_event_stmt->execute();

        if ($update_school_event_success && $update_schedule_success) {
            $pdo->commit();
            return true;
        } else {
            $pdo->rollBack();
            return false;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update Scheduled school event schedule failed. Error: ' . $e->getMessage());
    }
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

function getAllSchoolEvents(object $pdo): array {
    
    try {
        $get_query = 'SELECT * FROM school_events;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get school events failed. Error: ' . $e->getMessage());
    }
}

// Fetch school events row.
function getSchoolEventsRow(object $pdo, int $id): string {
    try {
        $get_query = 'SELECT * FROM school_events WHERE school_event_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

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
        throw new Exception('Fetch school events failed. Error: ' . $e->getMessage());
    }
}


// Function to generate school event reference number.
function generate_reference_number($pdo) {
    try {
        // Generate a random 10-digit number as a string to ensure compatibility with str_pad
        $random_number_str = strval(mt_rand(1, 9999999999));

        // Pad the string with leading zeros to guarantee a 10-digit length
        $random_number = str_pad($random_number_str, 10, '0', STR_PAD_LEFT);

        // Check if the generated reference number already exists in the database
        $sql = "SELECT COUNT(*) FROM school_events WHERE book_ref_number = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$random_number]);
        $exists = (int)$stmt->fetchColumn();
        
        if ($exists > 0) {
            return generate_reference_number($pdo);
        }

        return $random_number;
    } catch (PDOException $e) {
        throw new Exception('Generate school event reference number failed. Error: ' . $e->getMessage());
    }
}