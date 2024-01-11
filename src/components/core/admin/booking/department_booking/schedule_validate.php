<?php

declare(strict_types=1);

// Validate all Booking input.
function bookingScheduleValidate(
    object $pdo,
    string $event_name, 
    string $organization, 
    string $description, 
    string $venue_name,
    int $prepration_time,
    string $date_started,
    string $date_ended,
    string $start_time,
    string $end_time
): string {
    if ($error = validateBookingFields($event_name, $organization, $description, $venue_name)) {
        return $error;
    } elseif ($error = validateBookingOrganization($organization)) {
        return $error;
    } elseif ($error = validateBookingDescription($description)) {
        return $error;
    } elseif ($error = validateBookingTime($pdo, $venue_name, $prepration_time, $date_started, $date_ended, $start_time, $end_time)) {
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
function validateBookingTime(
    object $pdo, 
    string $venue_name, 
    string $prepration_time, 
    string $date_started, 
    string $date_ended, 
    string $start_time, 
    string $end_time
): string {
    // Format input dates and times to match the database format
    $formattedStartDate = date("Y-m-d", strtotime($date_started));
    $formattedEndDate = date("Y-m-d", strtotime($date_ended));
    $status = 'scheduled';

    // Convert to hours
    $prepration_timehours = (floatval($prepration_time) / 60) ?: $prepration_time;

    // Calculate hours and minutes
    $hours = floor($prepration_timehours);
    $minutes = round(($prepration_timehours - $hours) * 60);

    // Format as HH:MM
    $prepration_timeformatted = sprintf('%02d:%02d', $hours, $minutes);
    
    // Calculate the actual start and end times considering preparation time
    $adjustedStartTime = date("H:i:s", strtotime("-$prepration_timeformatted minutes", strtotime($start_time)));
    $adjustedEndTime = date("H:i:s", strtotime($end_time));

    // Calculate the preparation time range
    $preparationStartTime = date("H:i:s", strtotime("-$prepration_timeformatted minutes", strtotime($start_time)));
    $preparationEndTime = date("H:i:s", strtotime($start_time));

    // Check for conflicts with existing events.
    $sql = "SELECT COUNT(*) AS count
            FROM schedule
            WHERE venue_name = :venue_name AND status = :status
            AND ((start_date <= :end_date AND end_date >= :start_date)
                OR (start_date <= :start_date AND end_date >= :end_date))
            AND (
                -- Check for conflicts with the actual time of other events
                (start_time <= :adjusted_end_time AND end_time >= :adjusted_start_time)
                OR (start_time <= :adjusted_start_time AND end_time >= :adjusted_end_time)
                -- Check for conflicts with the preparation time of other events
                OR (start_time <= :preparationEndTime AND end_time >= :preparationStartTime)
                -- Check for conflicts with the preparation time of your event
                OR (start_time <= :adjustedEndTime AND end_time >= :adjustedStartTime)
            )";
 
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
    $stmt->bindParam(':start_date', $formattedStartDate, PDO::PARAM_STR);
    $stmt->bindParam(':end_date', $formattedEndDate, PDO::PARAM_STR);
    $stmt->bindParam(':adjusted_start_time', $adjustedStartTime, PDO::PARAM_STR);
    $stmt->bindParam(':adjusted_end_time', $adjustedEndTime, PDO::PARAM_STR);
    $stmt->bindParam(':preparationStartTime', $preparationStartTime, PDO::PARAM_STR);
    $stmt->bindParam(':preparationEndTime', $preparationEndTime, PDO::PARAM_STR);
    $stmt->bindParam(':status', $status, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result['count'] > 0) {
        return 'Booking schedule Failed. Please check the events in the calendar to avoid schedule conflicts.';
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
