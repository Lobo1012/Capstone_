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
        $sql = <<<'SQL'
            INSERT INTO approvals (organization, venue_name, purpose)
            VALUES (:organization, :venue_name, :purpose);
        SQL;

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':purpose', $purpose, PDO::PARAM_STR);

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
        $sql = 'SELECT * FROM approvals;';
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Read Approval Query Failed. Error: ' . $e->getMessage());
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
        $sql = 'DELETE FROM approvals WHERE id = :id;';
        $stmt = $pdo->prepare($sql);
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
 * Approving a request
 * 
 * @param object $pdo The database connection.
 * @param string $new_status The hidden status input.
 * @param int $approve_id The hidden id input.
 *
 * @return bool Returns true if the approving request is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function approveRequest(object $pdo, int $approve_id): bool {
    try {
        $new_status = 'approved';
        $time_approved = 'CURRENT_TIMESTAMP';

        $sql = <<<'SQL'
            UPDATE approvals
            SET status = :new_status, time_approved = :time_approved
            WHERE id = :id;
        SQL;

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':new_status',  $new_status, PDO::PARAM_STR);
        $stmt->bindParam(':time_approved',  $time_approved, PDO::PARAM_STR);
        $stmt->bindParam(':id', $approve_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Approving Approval Request Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Dissapproving a request
 * 
 * @param object $pdo The database connection.
 * @param string $new_status The hidden status input.
 * @param int $dissapprove_id The hidden id input.
 *
 * @return bool Returns true if the approval request was deleted successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function dissapproveRequest(object $pdo, int $dissapprove_id): bool {
    try {
        $new_status = 'rejected';
        $time_dissapproved = 'CURRENT_TIMESTAMP';

        $sql = <<<'SQL'
            UPDATE approvals
            SET status = :new_status, time_rejected = :time_rejected
            WHERE id = :id;
        SQL;

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':new_status',  $new_status, PDO::PARAM_STR);
        $stmt->bindParam(':time_rejected',  $time_dissapproved, PDO::PARAM_STR);
        $stmt->bindParam(':id', $dissapprove_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Approving Approval Request Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Displays approval requests for the user.
 *
 * @param object $pdo The database connection.
 *
 * @return void
 * @throws Exception If there was an error querying the database.
 */
function displayRequestToUser(object $pdo): void {
    try {
        // Iterates over the approval requests and displays them in a table.
        foreach (displayApprovalRequest($pdo) as $approvalRequest) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($approvalRequest['organization']) . '</td>';
            echo '<td>' . htmlspecialchars($approvalRequest['venue_name']) . '</td>';
            echo '<td>' . htmlspecialchars($approvalRequest['purpose']) . '</td>';

            // Checks the status of the approval and displays a badge with the corresponding color.
            if ($approvalRequest['status'] === 'pending') {
                echo '<td><span class=\'badge badge-warning\'>' . htmlspecialchars($approvalRequest['status']) . '</span></td>';
            } elseif ($approvalRequest['status'] === 'approved') {
                echo '<td><span class=\'badge badge-success\'>' . htmlspecialchars($approvalRequest['status']) . '</span></td>';
            } elseif ($approvalRequest['status'] === 'rejected') {
                echo '<td><span class=\'badge badge-danger\'>' . htmlspecialchars($approvalRequest['status']) . '</span></td>';
            }

            echo '<td>' . '2 days' . '</td>';
            echo '<td>' . date('m/d/Y g:i A', strtotime($approvalRequest['time_requested'])) . '</td>';

            // Checks if the time_approved and time_rejected columns are not null before passing to the function.
            if ($approvalRequest['time_approved'] && $approvalRequest['time_rejected'] !== null) {
                echo '<td>' . date('m/d/Y g:i A', strtotime($approvalRequest['time_approved'])) . '</td>';
                echo '<td>' . date('m/d/Y g:i A', strtotime($approvalRequest['time_rejected'])) . '</td>';
            } else {
                echo '<td></td>';
                echo '<td></td>';
            }

            echo '</tr>';
        }
    } catch (Exception $e) {
        throw new Exception('Fetch Approval Request Data Failed. Error: ' . $e->getMessage());
    }
}