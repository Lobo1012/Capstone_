<?php

declare(strict_types=1);

// Create event type.
function createEventType(object $pdo, string $event_type): bool {
    try {
        $insert_query = 'INSERT INTO eventTypes (eventType_name) VALUES (:event_type);';

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create event type failed. Error: ' . $e->getMessage());
    }
}

// Update event type.
function updateEventType(object $pdo, string $event_type, int $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE eventTypes 
            SET eventType_name = :event_type 
            WHERE eventType_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update event type failed. Error: ' . $e->getMessage());
    }
}

// Fetch event types.
function displayEventTypes(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM eventTypes;';

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch event types data failed. Error: ' . $e->getMessage());
    }
}

// Delete event type.
function deleteEventType(object $pdo, int $id): bool {
    try {
        $delete_query = 'DELETE FROM eventTypes WHERE eventType_id = :id;';

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete event type failed. Error: ' . $e->getMessage());
    }
}

// Display event type as option.
function displayEventTypeOptions(object $pdo): void {
    foreach (displayEventTypes($pdo) as $event_type) {
        echo '<option value="' . htmlspecialchars(ucfirst($event_type['eventType_name'])) . '">' . htmlspecialchars(ucfirst($event_type['eventType_name'])) . '</option>';
    } 
}

// Displays an HTML table of event type information.
function displayEventTypesTable(object $pdo): void {
    foreach (displayEventTypes($pdo) as $event_type) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($event_type['eventType_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($event_type['eventType_name']) . '</p></td>';
            echo '<td>
                <button class="btn btn-primary btn-sm editEvent_typebtn" data-id="' . $event_type['eventType_id'] . '" title="Edit"><i class="bi bi-pen-fill"></i></button>
                <button class="btn btn-danger btn-sm deleteEvent_typebtn" data-id="' . $event_type['eventType_id'] . '" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}