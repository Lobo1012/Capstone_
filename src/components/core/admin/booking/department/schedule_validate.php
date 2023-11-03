<?php

declare(strict_types=1);

/**
 * Validate all Booking input.
 * 
 * @param string $event The event name input.
 * @param string $organization The organization input.
 * @param string $description The description input.
 * @param string $event_started The event_started datetime.
 * @param string $event_ended The event_ended datetime.
 *-
 * @return string An error messages for each input.
 */
function bookingScheduleValidate(
    object $pdo,
    int $booking_id,
    string $event_name, 
    string $organization, 
    string $description, 
    string $venue_name, 
    string $event_started, 
    string $event_ended
): string {
    if ($inputs_error = validateBookingFields( $event_name, $organization, $description, $venue_name, $event_started, $event_ended)) {
        return $inputs_error;
    } elseif ($event_error = validateBookingEvent($event_name)) {
        return $event_error;
    } elseif ($oragnization_error = validateBookingOrganization($organization)) {
        return $oragnization_error;
    } elseif ($description_error = validateBookingDescription($description)) {
        return $description_error;
    } elseif ($date_time_error = validateBookingTime($pdo, $event_started, $event_ended, $venue_name)) {
        return $date_time_error;
    }
    return '';
}
/**
 * Validate input fields.
 * 
 * @param string $event_name The event input.
 * @param string $organization The organization input.
 * @param string $description The description input.
 * @param string $venue_name The venue input.
 * @param string $event_started The event_started input.
 * @param string $event_ended The event_ended input.
 *
 * @return string An error message if there is an empty inputs, otherwise empty string.
 */
function validateBookingFields(
        string $event_name,
        string $organization,
        string $description,
        string $venue_name,
        string $event_started,
        string $event_ended
): string {
    if (empty($event_name) ||
        empty($organization) ||
        empty($description) ||
        empty($venue_name) ||
        empty($event_started) ||
        empty($event_ended)
    ) {
        return 'All fields are required.';
    }
    return '';
}

/**
 * Validate the event name.
 * 
 * @param string $event The event name input.
 * 
 * @return string Returns an error message if the $event is invalid, otherwise empty string.
 */
function validateBookingEvent(string $event_name): string {
    if (strlen($event_name) < 2) {
        return 'Event name is too short.';
    } elseif (strlen($event_name) > 100) {
        return 'Event name is too long.';
    }
    return '';
}

/** 
 * Validate the organization input.
 * 
 * @param string $organization The organization input.
 * 
 * @return string Returns an error message if the organization is invalid, otherwise empty string.
 */
function validateBookingOrganization(string $organization): string {
    if (strlen($organization) < 2) {
        return 'Organization is too short.';
    } elseif (strlen($organization) > 100) {
        return 'Organization is too long.';
    }
    return '';
}

/** 
 * Validate the description input.
 * 
 * @param string $description The description input.
 * 
 * @return string Returns an error message if the description is invalid, otherwise empty string.
 */
function validateBookingDescription(string $description): string {
    if (strlen($description) < 4) {
        return 'Description is too short.';
    } elseif (strlen($description) > 250) {
        return 'Description is too long.';
    }
    return '';
}

/**
 * Validate the start and end datetimes.
 *
 * @return string Returns an error message if the start or end datetime is invalid, otherwise an empty string.
 */
function validateBookingTime($pdo, $event_started, $event_ended, $venue_name): string {
    // Check for conflicts with existing events.
    $get_query = <<<'SQL'
        SELECT event_started, event_ended
        FROM schedule
        WHERE (event_started <= :event_ended AND event_ended >= :event_started AND venue_name = :venue_name) 
        OR(event_started >= :event_started AND event_ended <= :event_ended AND venue_name = :venue_name);
    SQL;

    $stmt = $pdo->prepare($get_query);
    $stmt->bindParam(':event_started', $event_started);
    $stmt->bindParam(':event_ended', $event_ended);
    $stmt->bindParam(':venue_name', $venue_name);
    $stmt->execute();
    $results = $stmt->fetchAll();

    if (!empty($results)) {
        return "I'm sorry, but the event time you requested conflicts with an upcoming event.";
    }

    return '';
}
