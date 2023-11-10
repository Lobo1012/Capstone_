<?php

declare(strict_types=1);

// Create event type validator.
function eventTypeCreateValidator(object $pdo, string $event_type): string {
    if ($error = validateInputField($event_type)) {
        return $error;
    } elseif ($error = validateEventType($event_type)) {
        return $error;
    } elseif ($error = validateDuplicate($pdo, $event_type)) {
        return $error;
    }
    return '';
}

// Edit event type validator.
function eventTypeEditValidator(object $pdo, string $event_type, int $id): string {
    if ($error = validateNoChanges($pdo, $event_type, $id)) {
        return $error;
    } elseif ($error = validateEventType($event_type)) {
        return $error;
    } elseif ($error = validateDuplicate($pdo, $event_type)) {
        return $error;
    }
    return '';
}

// Validate event type empty input field.
function validateInputField(string $event_type): string {
    if (empty($event_type)) {
        return 'Event type is required.';
    }
    return '';
}

// Validate event type length.
function validateEventType(string $event_type): string {
    if (strlen($event_type) < 2) {
        return 'Event type is too short.';
    } elseif (strlen($event_type) > 50) {
        return 'Event type is too long.';
    }
    return '';
}

// Validate event type duplicate.
function validateDuplicate(object $pdo, string $event_type): string {   
    try {
        $get_query = 'SELECT * FROM eventTypes WHERE eventType_name = :event_type;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Event type ' . $event_type . ' already exists.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check event type duplicate failed. Error: ' . $e->getMessage());
    }
}

// Validate page input changes.
function validateNoChanges(object $pdo, string $event_type, int $id): string {
    try {
        $get_query = 'SELECT * FROM eventTypes WHERE eventType_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $event_type_ = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($event_type_['eventType_name'] === $event_type) {
            return 'No changes made to event type ID ' . $id . '.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate event type data changes failed. Error: ' . $e->getMessage());
    }
}