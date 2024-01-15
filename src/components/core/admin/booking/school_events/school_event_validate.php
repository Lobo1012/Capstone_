<?php

declare(strict_types=1);

// Validate all school event input.
function schoolEventValidate(
    object $pdo, 
    string $event_name, 
    string $description, 
    string $venue_name, 
    string $date_started, 
    string $date_ended, 
    string $start_time, 
    string $end_time,
    string $prep_time
): string {
    if ($error = validateSchoolEventFields($event_name, $description, $venue_name)) {
        return $error;
    } elseif ($error = validateSchoolEventDescription($description)) {
        return $error;
    } elseif ($error = validatePrepTime($pdo, $venue_name, $date_started, $date_ended, $start_time, $end_time, $prep_time)) {
        return $error;
    } elseif ($error = validateSchoolEventTime($pdo, $venue_name, $date_started, $date_ended, $start_time, $end_time)) {
        return $error;
    }
    return '';
}

// Validate input fields.
function validateSchoolEventFields(string $event_name, string $description, string $venue_name): string {
    if (empty($event_name) || empty($description) || empty($venue_name)) {
        return 'All fields are required.';
    }
    return '';
}

// Department edit schedule validator.
function scheduleEditValidate(
    object $pdo,
    int $school_event_id,
    string $venue_name, 
    string $event_started, 
    string $event_ended
): string {
    if ($error = checkIfDataChanged($pdo, $school_event_id, $venue_name, $event_started, $event_ended)) {
        return $error;
    } elseif ($error = validateBookingTime($pdo, $event_started, $event_ended, $venue_name)) {
        return $error;
    }
    return '';
}

// Validate the organization input.
function validateBookingOrganization(string $organization): string {
    if (strlen($organization) < 2) {
        return 'Organization is too short.';
    } elseif (strlen($organization) > 100) {
        return 'Organization is too long.';
    }
    return '';
}

// Validate the description input.
function validateSchoolEventDescription(string $description): string {
    if (strlen($description) < 5) {
        return 'Description is too short.';
    } elseif (strlen($description) > 500) {
        return 'Description is too long.';
    }
    return '';
}

// Validate the start and end datetimes.
function validateSchoolEventTime(
    object $pdo, 
    string $venue_name, 
    string $date_started, 
    string $date_ended, 
    string $start_time, 
    string $end_time
): string {
    // Format input dates and times to match the database format
    $status = 'scheduled';

    // Check for conflicts with existing events.
    $sql = "SELECT COUNT(*) AS count
            FROM schedule
            WHERE venue_name = :venue_name AND status = :status
            AND ((start_date <= :end_date AND end_date >= :start_date)
                OR (start_date <= :start_date AND end_date >= :end_date))
            AND ((start_time <= :end_time AND end_time >= :start_time)
                OR (start_time <= :start_time AND end_time >= :end_time))";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
    $stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
    $stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
    $stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
    $stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
    $stmt->bindParam(':status', $status, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result['count'] > 0) {
        return 'Create school event schedule failed .Please check the events in calendar to avoid schedule conflicts.';
    }
    
    return '';
}

// Check if school events data changed.
function checkIfDataChanged(object $pdo, int $school_event_id, string $venue_name, string $event_started, string $event_ended): string {
    try {
        $get_query = 'SELECT * FROM school_events WHERE school_event_id = :school_event_id AND venue_name = :venue_name AND event_started = :event_started AND event_ended = :event_ended';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':school_event_id', $school_event_id, PDO::PARAM_INT);
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
        $stmt->execute();

        $current_school_events = $stmt->fetchAll();

        if (count($current_school_events) > 0) {
            return 'No changes made to school event ID number: ' . $school_event_id . '.';
        } else {
            return '';
        }
    } catch (Exception $e) {
        throw new Exception('Check school event data failed. Error: ' . $e->getMessage());
    }
}

// Validate the start and end datetimes.
function validatePrepTime(
    object $pdo, 
    string $venue_name, 
    string $date_started, 
    string $date_ended, 
    string $start_time, 
    string $end_time, 
    string $prep_time
): string {
    $status = 'scheduled';

    // Adjust end_time if preparation time is included
    if ($prep_time !== '0') {
        $total_seconds = $prep_time * 3600;
        $new_prep_time = date('H:i:s', $total_seconds);

        // Convert $start_time to seconds and subtract $total_seconds
        $new_start_time_seconds = strtotime($start_time) - strtotime($new_prep_time);

        // Format the result back into 'H:i:s'
        $new_start_time = date('H:i:s', $new_start_time_seconds);

            // Check for conflicts with existing events.
        $get_query = "SELECT COUNT(*) AS count
        FROM schedule
        WHERE venue_name = :venue_name AND status = :status
        AND ((start_date <= :end_date AND end_date >= :start_date)
            OR (start_date <= :start_date AND end_date >= :end_date))
        AND ((TIME_FORMAT(TIMEDIFF(start_time, TIME_FORMAT(SEC_TO_TIME(preparation_time * 3600), '%H:%i:%s')), '%H:%i:%s') <= :end_time AND end_time >= :start_time)
            OR (TIME_FORMAT(TIMEDIFF(start_time, TIME_FORMAT(SEC_TO_TIME(preparation_time * 3600), '%H:%i:%s')), '%H:%i:%s') <= :start_time AND end_time >= :end_time))";

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
        $stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
        $stmt->bindParam(':start_time', $new_start_time, PDO::PARAM_STR);
        $stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result['count'] > 0) {
            return 'Preparation Time conflict';
        }
        return '';
    } else{// Check for conflicts with existing events.
        $get_query = "SELECT COUNT(*) AS count
                    FROM schedule
                    WHERE venue_name = :venue_name AND status = :status
                    AND ((start_date <= :end_date AND end_date >= :start_date)
                        OR (start_date <= :start_date AND end_date >= :end_date))
                    AND ((TIME_FORMAT(TIMEDIFF(start_time, TIME_FORMAT(SEC_TO_TIME(preparation_time * 3600), '%H:%i:%s')), '%H:%i:%s') <= :end_time AND end_time >= :start_time)
                        OR (TIME_FORMAT(TIMEDIFF(start_time, TIME_FORMAT(SEC_TO_TIME(preparation_time * 3600), '%H:%i:%s')), '%H:%i:%s') <= :start_time AND end_time >= :end_time))";
    
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
        $stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
        $stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
        $stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($result['count'] > 0) {
            return 'Preparation Time conflict';
        }
        return '';
    }
    return '';
}
