<?php

declare(strict_types=1);

/**
 * Validate all booking input.
 * 
 * @param string $event The event name input.
 * @param string $organization The organization input.
 * @param string $description The description input.
 * @param string $event_started The event_started datetime.
 * @param string $event_ended The event_ended datetime.
 *-
 * @return string An error messages for each input.
 */
function bookingValidate(
    string $event_name, 
    string $organization, 
    string $description, 
    string $venue_name, 
    string $event_started, 
    string $event_ended
): string {
    if ($inputs_error = validateBookingFields($event_name, $organization, $description, $venue_name, $event_started, $event_ended)) {
        return $inputs_error;
    } elseif ($event_error = validateBookingEvent($event_name)) {
        return $event_error;
    } elseif ($oragnization_error = validateBookingOrganization($organization)) {
        return $oragnization_error;
    } elseif ($description_error = validateBookingDescription($description)) {
        return $description_error;
    } elseif ($date_time_error = validateBookingTime($event_started, $event_ended)) {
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
        return 'All fields are required!';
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
    } elseif (strlen($event_name) > 50) {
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
    } elseif (strlen($organization) > 50) {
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
function validateBookingTime($event_started, $event_ended): string {
    $current_datetime = date('Y-m-d H:i:s');
    
    if ($event_started <= $current_datetime) {
        return 'The start date and time must be in the future.';
    } elseif ($event_ended <= $event_started) {
        return 'The end date and time must be after the start date and time.';
    }
    return '';
}