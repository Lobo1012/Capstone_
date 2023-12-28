<?php

declare(strict_types=1);

// Validate all Approval input.
function approvalValidate(
    object $pdo,
    int $department_id,
    string $event_name, 
    string $organization, 
    string $description, 
    string $venue_name, 
    string $event_started, 
    string $event_ended
): string {
    if ($inputs_error = validateApprovalFields( $event_name, $organization, $description, $venue_name, $event_started, $event_ended)) {
        return $inputs_error;
    } elseif ($event_error = validateApprovalEvent($event_name)) {
        return $event_error;
    } elseif ($oragnization_error = validateApprovalOrganization($organization)) {
        return $oragnization_error;
    } elseif ($description_error = validateApprovalDescription($description)) {
        return $description_error;
    } elseif ($date_time_error = validateApprovalTime($pdo ,$event_started, $event_ended)) {
        return $date_time_error;
    }elseif ($schedule_error = validateSchedule($pdo ,$event_started, $event_ended, $venue_name)) {
        return $schedule_error;
    }
    // elseif ($request_error = hasDepartmentMadeRequestInPast24Hours($pdo, $department_id)) {
    //     return $request_error;
    // }
    return '';
}

// Validate input fields.
function validateApprovalFields(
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

// Validate the event name.
function validateApprovalEvent(string $event_name): string {
    if (strlen($event_name) < 4) {
        return 'Event name is too short.';
    } elseif (strlen($event_name) > 100) {
        return 'Event name is too long.';
    }
    return '';
}

// Validate the organization input.
function validateApprovalOrganization(string $organization): string {
    if (strlen($organization) < 2) {
        return 'Organization is too short.';
    } elseif (strlen($organization) > 100) {
        return 'Organization is too long.';
    }
    return '';
}

// Validate the description input.
function validateApprovalDescription(string $description): string {
    if (strlen($description) < 4) {
        return 'Description is too short.';
    } elseif (strlen($description) > 250) {
        return 'Description is too long.';
    }
    return '';
}

function validateApprovalTime($pdo, $event_started, $event_ended): string {
    // Check if the event start date and time is in the future.
    $current_datetime = date('Y-m-d H:i:s');
        if ($event_started <= $current_datetime) {
            return 'The start date and time must be in the future.';
        } elseif ($event_ended <= $event_started) {
            return 'The end date and time must be after the start date and time.';
        }
    return '';
}

function validateSchedule($pdo, $event_started, $event_ended, $venue_name): string {
    
    // Check for conflicts with existing events.
    $get_query = <<<'SQL'
        SELECT event_started, event_ended, venue_name
        FROM schedule
        WHERE (event_started <= :event_ended AND event_ended >= :event_started AND venue_name = :venue_name) OR(event_started >= :event_started 
        AND event_ended <= :event_ended AND venue_name = :venue_name);
    SQL;

    $stmt = $pdo->prepare($get_query);
    $stmt->bindParam(':event_started', $event_started);
    $stmt->bindParam(':event_ended', $event_ended);
    $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
    $stmt->execute();
    $results = $stmt->fetchAll();

    if (!empty($results)) {
        return "The event time you requested conflicts with an upcoming event.";
    }

    return '';
}

// Checks if a department has made a request in the past 24 hours.
function hasDepartmentMadeRequestInPast24Hours(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT last_request FROM department_users WHERE department_id = :department_id';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_STR);
        $stmt->execute();
        $lastRequestTimestamp = $stmt->fetchColumn();

        // If the last_request is empty, the department has not made a request before.
        if (empty($lastRequestTimestamp)) {
            return '';
        }

        // Get the current timestamp.
        $currentTimestamp = time();

        // Calculate the difference between the current time and the last request time in seconds.
        $timeDifference = $currentTimestamp - strtotime($lastRequestTimestamp);

        // If the time difference is less than 24 hours (24 hours * 3600 seconds), return an error message.
        if ($timeDifference < 24 * 3600) {
            return 'You have already made a request today. Please try again tomorrow.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate department 24 hours request failed. Error: ' . $e->getMessage());
    }
}