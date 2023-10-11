<?php

declare(strict_types=1);

/**
 * Create approval request.
 * 
 * @param object $pdo The database connection.
 * @param string $organization The organization input.
 * @param string $venue The venue input.
 * @param string $purpose The purpose input.
 *
 * @return bool Returns true if the approval creation is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function createApprovalRequest(object $pdo, string $organization, string $venue, string $purpose): bool {
    try {
        // Heredoc syntax
        $insert_query = <<<'SQL'
            INSERT INTO approval (organization, venue, purpose, request_duration)
            VALUES (:organization, :venue, :purpose, NOW() + INTERVAL 48 HOUR);
        SQL;

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $stmt->bindParam(':venue', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':purpose', $purpose, PDO::PARAM_STR);
        $stmt->bindParam(':request_duration', $request_duration, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create Approval Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Fetch approval request.
 *
 * @param object $pdo The database connection.
 * 
 * @return array Returns the approval request data if the query is successful, otherwise 0.
 * @throws Exception If there was an error querying the database.
 */
function displayApprovalRequest(object $pdo): array {
    try {
        $read_query = 'SELECT * FROM approval;';
        $stmt = $pdo->prepare($read_query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Read Approval Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Update approval status.
 * 
 * @param object $pdo The database connection.
 * @param int $id The hidden id.
 * @param string $new_status The status select.
 *
 * @return bool Returns true if the approval status update was successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function UpdateApprovalStatus(object $pdo, int $id, string $new_status): bool {
    try {
        $update_query = 'UPDATE approval SET status = :new_status WHERE id = :id;';
        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':new_status',  $new_status, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update Approval Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Delete approval request.
 * 
 * @param object $pdo The database connection.
 * @param int $id The hidden id.
 *
 * @return bool Returns true if the approval request was deleted successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function DeleteApprovalRequest(object $pdo, int $id): bool {
    try {
        $delete_query = 'DELETE FROM approval WHERE id = :id;';
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete Approval Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Get the countdown value.
 *
 * @return bool Returns true if there is a countdown value, otherwise 0.
 * @throws Exception If there was an error querying the database.
 */
function getCountdownValue(): bool {
    try {
        $sql = 'SELECT countdown FROM approval WHERE id = :id;';
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $_SESSION['approval_id'], PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn();
    } catch (Exception $e) {
        throw new Exception('Fetch Countdown Query Failed. Error: ' . $e->getMessage());
    }
}