<?php

declare(strict_types=1);

/**
 * Validate all Approval input.
 * 
 * @param string $event The event name input.
 * @param string $organization The organization input.
 * @param string $description The description input.
 * @param string $event_started The event_started datetime.
 * @param string $event_ended The event_ended datetime.
 *-
 * @return string An error messages for each input.
 */
function approvalValidate(
    object $pdo,
    int $customer_id,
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
    } elseif ($date_time_error = validateApprovalTime($pdo, $event_started, $event_ended, $venue_name)) {
        return $date_time_error;
    } elseif ($dept_time_error = validateTimeInDeptRequests($pdo, $event_started, $event_ended, $venue_name)) {
        return $dept_time_error;
    } elseif ($customer_time_error = validateTimeInCustomerRequests($pdo, $event_started, $event_ended, $venue_name)) {
        return $customer_time_error;
    }elseif ($request_error = hasCustomerMadeRequestInPast24Hours($pdo, $customer_id)) {
        return $request_error;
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

/**
 * Validate the event name.
 * 
 * @param string $event The event name input.
 * 
 * @return string Returns an error message if the $event is invalid, otherwise empty string.
 */
function validateApprovalEvent(string $event_name): string {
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
function validateApprovalOrganization(string $organization): string {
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
function validateApprovalDescription(string $description): string {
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
function validateApprovalTime($pdo, $event_started, $event_ended, $venue_name): string {
    // Check if the event start date and time is in the future.
    $current_datetime = date('Y-m-d H:i:s');
    if ($event_started <= $current_datetime) {
        return 'The start date and time must be in the future.';
    }

    // Check if the event end date and time is after the start date and time.
    if ($event_ended <= $event_started) {
        return 'The end date and time must be after the start date and time.';
    }

    // Check for conflicts with existing events.
    $get_query = <<<'SQL'
        SELECT event_started, event_ended, venue_name
        FROM schedule
        WHERE (event_started <= :event_ended AND event_ended >= :event_started AND venue_name = :venue_name) 
        OR (event_started >= :event_started AND event_ended <= :event_ended AND venue_name = :venue_name);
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

/**
 * Validates the event time in department requests.
 *
 * @param object $pdo The PDO object.
 * @param string $eventStarted The start date and time of the event.
 * @param string $eventEnded The end date and time of the event.
 *
 * @return string An error message if the event time conflicts with existing events, or an empty string if the event time is valid.
 *
 * @throws Exception If the department requests query fails.
 */
function validateTimeInDeptRequests($pdo, $event_started, $event_ended, $venue_name): string {
    // Check for conflicts with existing events.
    $get_query = <<<'SQL'
        SELECT event_started, event_ended, venue_name
        FROM department_requests
        WHERE(event_started <= :event_ended AND event_ended >= :event_started AND venue_name = :venue_name) OR (event_started >= :event_started 
        AND event_ended <= :event_ended AND venue_name = :venue_name);
    SQL;    

    $stmt = $pdo->prepare($get_query);
    $stmt->bindParam(':event_started', $event_started);
    $stmt->bindParam(':event_ended', $event_ended);
    $stmt->bindParam(':venue_name', $venue_name);
    $stmt->execute();
    $results = $stmt->fetchAll();

    if (!empty($results)) {
        return 'The event time you selected conflicts with other requests.';
    }

    return '';
}

function validateTimeInCustomerRequests($pdo, $event_started, $event_ended, $venue_name): string {
    // Check for conflicts with existing events.
    $get_query = <<<'SQL'
        SELECT event_started, event_ended
        FROM customer_requests
        WHERE (event_started <= :event_ended AND event_ended >= :event_started AND venue_name = :venue_name) OR (event_started >= :event_started 
        AND event_ended <= :event_ended AND venue_name = :venue_name);
    SQL;

    $stmt = $pdo->prepare($get_query);
    $stmt->bindParam(':event_started', $event_started);
    $stmt->bindParam(':event_ended', $event_ended);
    $stmt->bindParam(':venue_name', $venue_name);
    $stmt->execute();
    $results = $stmt->fetchAll();

    if (!empty($results)) {
        return 'The event time you selected conflicts with other requests.';
    }
    return '';
}

/**
 * Checks if a customer has made a request in the past 24 hours.
 *
 * @param object $pdo The database connection.
 * @param int $customer_id The ID of the customer to check.
 *
 * @return string Returns a message indicating whether the customer has made a request in the past 24 hours.
 */
function hasCustomerMadeRequestInPast24Hours($pdo, $customer_id): string {
    try {
        // Get the timestamp of the customer's last request.
        $sql = 'SELECT last_request FROM customers WHERE customer_id = :customer_id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_STR);
        $stmt->execute();
        $lastRequestTimestamp = $stmt->fetchColumn();

        // If the last_request is empty, the customer has not made a request before.
        if (empty($lastRequestTimestamp)) {
            return ''; // You can return an empty string or any other appropriate response.
        }

        // Get the current timestamp.
        $currentTimestamp = time(); // Get the current Unix timestamp.

        // Calculate the difference between the current time and the last request time in seconds.
        $timeDifference = $currentTimestamp - strtotime($lastRequestTimestamp);

        // If the time difference is less than 24 hours (24 hours * 3600 seconds), return an error message.
        if ($timeDifference < 24 * 3600) {
            return 'You have already made a request today. Please try again tomorrow.';
        } else {
            return ''; // The customer can make a new request.
        }
    } catch (Exception $e) {
        throw new Exception('Validate customer 24 request failed. Error: ' . $e->getMessage());
    }
}