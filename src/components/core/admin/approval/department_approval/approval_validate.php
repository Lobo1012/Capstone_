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
    if ($error = validateApprovalFields($event_name, $organization, $description, $venue_name, $event_started, $event_ended)) {
        return $error;
    } elseif ($error = validateApprovalEvent($event_name)) {
        return $error;
    } elseif ($error = validateApprovalOrganization($organization)) {
        return $error;
    } elseif ($error = validateApprovalDescription($description)) {
        return $error;
    } elseif ($error = validateApprovalTime($pdo ,$event_started, $event_ended, $venue_name)) {
        return $error;
    } elseif ($error = validateTimeInDeptRequests($pdo, $event_started, $event_ended, $venue_name)) {
        return $error;
    } elseif ($error = validateTimeInCustomerRequests($pdo, $event_started, $event_ended, $venue_name)) {
        return $error;
    }elseif ($error = hasDepartmentMadeRequestInPast24Hours($pdo, $department_id)) {
        return $error;
    }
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

// Validate the start and end datetimes.
function validateApprovalTime(object $pdo, string $event_started, string $event_ended, string $venue_name): string {
    $current_datetime = date('Y-m-d H:i:s');

    try {
        if ($event_started <= $current_datetime) {
            return 'The start date and time must be in the future.';
        } elseif ($event_ended <= $event_started) {
            return 'The end date and time must be after the start date and time.';
        }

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
            return 'Requested time conflicts. Please choose another slot.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate department approval time failed. Error: ' . $e->getMessage());
    }
}

// Validate department event started request.
function validateTimeInDeptRequests(object $pdo, string $event_started, string $event_ended, string $venue_name): string {
    try {
        $get_query = <<<'SQL'
            SELECT event_started, event_ended, venue_name
            FROM department_requests
            WHERE(event_started <= :event_ended AND event_ended >= :event_started AND venue_name = :venue_name) OR (event_started >= :event_started 
            AND event_ended <= :event_ended AND venue_name = :venue_name);
        SQL;    

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':event_started', $event_started);
        $stmt->bindParam(':event_ended', $event_ended);
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->execute();
        $results = $stmt->fetchAll();

        if (!empty($results)) {
            return 'The selected time conflicts with other commitments. Please choose another time slot.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate department event started request failed. Error: ' . $e->getMessage());
    }
}

// Validate department event started request.
function validateTimeInCustomerRequests(object $pdo, string $event_started, string $event_ended, string $venue_name): string {
    try {
        $get_query = <<<'SQL'
            SELECT event_started, event_ended
            FROM customer_requests
            WHERE (event_started <= :event_ended AND event_ended >= :event_started AND venue_name = :venue_name) OR (event_started >= :event_started 
            AND event_ended <= :event_ended AND venue_name = :venue_name);
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':event_started', $event_started);
        $stmt->bindParam(':event_ended', $event_ended);
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->execute();
        $results = $stmt->fetchAll();

        if (!empty($results)) {
            return 'The chosen time conflicts with other arrangements. Please select a different time slot.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate customer event started request failed. Error: ' . $e->getMessage());
    }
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