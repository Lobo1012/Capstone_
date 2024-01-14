<?php

declare(strict_types=1);

// Validate all Booking input.
function bookingScheduleValidate(
    object $pdo,
    string $event_name, 
    string $organization, 
    string $description, 
    string $venue_name,
    string $date_started,
    string $date_ended,
    string $start_time,
    string $end_time,
    string $prep_time
): string {
    if ($error = validateBookingFields($event_name, $organization, $description, $venue_name)) {
        return $error;
    } elseif ($error = validateBookingOrganization($organization)) {
        return $error;
    } elseif ($error = validateBookingDescription($description)) {
        return $error;
    } elseif ($error = validatePrepTime($pdo, $venue_name, $date_started, $date_ended, $start_time, $end_time, $prep_time)) {
        return $error;
    } elseif ($error = validateBookingTime($pdo, $venue_name, $date_started, $date_ended, $start_time, $end_time)) {
        return $error;
    }
    return '';
}

// Validate input fields.
function validateBookingFields(
    string $event_name,
    string $organization,
    string $description,
    string $venue_name
): string {
    if (empty($event_name) ||
        empty($organization) ||
        empty($description) ||
        empty($venue_name)
    ) {
        return 'All fields are required.';
    }
    return '';
}

// Department edit schedule validator.
function scheduleEditValidate(
    object $pdo,
    int $booking_id,
    string $venue_name, 
    string $event_started, 
    string $event_ended
): string {
    if ($error = checkIfDataChanged($pdo, $booking_id, $venue_name, $event_started, $event_ended)) {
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
function validateBookingDescription(string $description): string {
    if (strlen($description) < 5) {
        return 'Description is too short.';
    } elseif (strlen($description) > 500) {
        return 'Description is too long.';
    }
    return '';
}

// Validate the start and end datetimes.
function validateBookingTime($pdo, $venue_name, $date_started, $date_ended, $start_time, $end_time): string {
    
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
        return 'Booking schedule Failed .Please check the events in calendar to avoid schedule conflicts.';
    }
    
    return '';
}

// Check if data changed.
function checkIfDataChanged(object $pdo, int $booking_id, string $venue_name, string $event_started, string $event_ended): string {
    try {
        $get_query = 'SELECT * FROM schedule WHERE booking_id = :booking_id AND venue_name = :venue_name AND event_started = :event_started AND event_ended = :event_ended';

        $currentSchedule = $pdo->prepare($get_query);
        $currentSchedule->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $currentSchedule->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $currentSchedule->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $currentSchedule->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
        $currentSchedule->execute();

        $current_booking_schedule = $currentSchedule->fetchAll();

        if (count($current_booking_schedule) > 0) {
            return 'No changes made to booking ID number: ' . $booking_id . '.';
        } else {
            return '';
        }
    } catch (Exception $e) {
        throw new Exception('Check Booking data failed. Error: ' . $e->getMessage());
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
    if ($prep_time === '1') {
        $start_time = date('H:i:s', strtotime($start_time) - 3600); // Adding 1 hour
    }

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
