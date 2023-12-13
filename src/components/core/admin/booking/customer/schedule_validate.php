<?php

declare(strict_types=1);

// Validate all Booking input.
function bookingScheduleValidate(
    object $pdo,
    string $event_name, 
    string $organization, 
    string $description, 
    string $venue_name, 
    string $event_started, 
    string $event_ended
): string {
    if ($error = validateBookingFields($event_name, $organization, $description, $venue_name, $event_started, $event_ended)) {
        return $error;
    } elseif ($error = validateBookingOrganization($organization)) {
        return $error;
    } elseif ($error = validateBookingDescription($description)) {
        return $error;
    } elseif ($error = validateBookingTime($pdo, $event_started, $event_ended, $venue_name)) {
        return $error;
    }
    return '';
}

function bookingOnlineValidate(
    object $pdo,
    string $event_name, 
    string $organization, 
    string $description, 
    string $venue_name, 
    string $event_started, 
    string $event_ended,
    string $reference_number
): string {
    if ($error = validateBookingFields($event_name, $organization, $description, $venue_name, $event_started, $event_ended)) {
        return $error;
    } elseif ($error = validateBookingOrganization($organization)) {
        return $error;
    } elseif ($error = validateBookingDescription($description)) {
        return $error;
    } elseif ($error = validateBookingTime($pdo, $event_started, $event_ended, $venue_name)) {
        return $error;
    } elseif ($error = validateReferenceNumber($pdo, $reference_number)) {
        return $error;
    }
    return '';
}

function referenceNumberValidate(
    object $pdo,
    string $reference_number
): string {
    if ($error = validateReferenceNumber($pdo, $reference_number)) {
        return $error;
    }
    return '';
}

// Validate input fields.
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

function validateReferenceNumber(PDO $pdo, string $reference_number): string
{   
    if (empty($reference_number) 
    ) {
        return 'Reference number field is required when you selected GCash payment.';
    }

    $sql = "SELECT COUNT(*) FROM gcashPayment WHERE reference_number = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$reference_number]);

    $exists = (int)$stmt->fetchColumn();

    if ($exists > 0) {
        return "Reference Number is already used";
    }

    return '';
}


function scheduleEditValidate(
    object $pdo,
    int $booking_id,
    string $venue_name, 
    string $event_started, 
    string $event_ended
): string {
    if ($error = checkIfDataChanged($pdo, $booking_id, $venue_name, $event_started, $event_ended)) {
        return $error;
    }elseif ($error = validateBookingTime($pdo, $event_started, $event_ended, $venue_name)) {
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
    } elseif (strlen($description) > 250) {
        return 'Description is too long.';
    }
    return '';
}

// Validate the start and end datetimes.
function validateBookingTime($pdo, $event_started, $event_ended, $venue_name): string {
    // Check for conflicts with existing events.
    $get_query = <<<'SQL'
        SELECT event_started, event_ended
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
        return 'Sorry, but the event time you requested conflicts with an upcoming event.';
    }
    return '';
}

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
