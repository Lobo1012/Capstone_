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
        $sql = 'UPDATE approvals SET status = :new_status WHERE id = :id;';
        $stmt = $pdo->prepare($sql);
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
 * Get the countdown value.
 *
 * @return bool Returns true if there is a countdown value, otherwise 0.
 * @throws Exception If there was an error querying the database.
 */
function getCountdownValue(): bool {
    try {
        $sql = 'SELECT countdown FROM approvals WHERE id = :id;';
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $_SESSION['approval_id'], PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn();
    } catch (Exception $e) {
        throw new Exception('Fetch Countdown Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Displays approval requests for the approver.
 *
 * @param object $pdo The database connection.
 *
 * @return void
 * @throws Exception If there was an error querying the database.
 */
function displayRequestToApprover(object $pdo): void {
    try {
        // Iterates over the approval requests and displays them in a table.
        foreach (displayApprovalRequest($pdo) as $approval) {
            echo '<tr>';
            echo '<td>' . $approval['organization'] . '</td>';
            echo '<td>' . $approval['venue_name'] . '</td>';
            echo '<td>' . $approval['purpose'] . '</td>';

            // Checks the status of the approval and displays a badge with the corresponding color.
            if ($approval['status'] === 'pending') {
                echo '<td><span class=\'badge badge-warning\'>' . $approval['status'] . '</span></td>';
            } elseif ($approval['status'] === 'approved') {
                echo '<td><span class=\'badge badge-success\'>' . $approval['status'] . '</span></td>';
            } elseif ($approval['status'] === 'rejected') {
                echo '<td><span class=\'badge badge-danger\'>' . $approval['status'] . '</span></td>';
            }

            echo '<td>' . '2 days' . '</td>';
            echo '<td>' . date('m/d/Y g:i A', strtotime($approval['time_requested'])) . '</td>';

            // Checks if the time_approved and time_rejected columns are not null before passing to the function.
            if ($approval['time_approved'] && $approval['time_rejected'] !== null) {
                echo '<td>' . date('m/d/Y g:i A', strtotime($approval['time_approved'])) . '</td>';
                echo '<td>' . date('m/d/Y g:i A', strtotime($approval['time_rejected'])) . '</td>';
            } else {
                echo '<td></td>';
                echo '<td></td>';
            }

            echo '<td>' . 'Allester Corton' . '</td>';
            echo '<td>
                <span><button>Approve</button></span>
                <span><button>Dissapprove</button></span>
            </td>';

            echo '</tr>';
        }
    } catch (Exception $e) {
        throw new Exception('Fetch Approval Data Failed. Error: ' . $e->getMessage());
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
        foreach (displayApprovalRequest($pdo) as $approval) {
            echo '<tr>';
            echo '<td>' . $approval['organization'] . '</td>';
            echo '<td>' . $approval['venue_name'] . '</td>';
            echo '<td>' . $approval['purpose'] . '</td>';

            // Checks the status of the approval and displays a badge with the corresponding color.
            if ($approval['status'] === 'pending') {
                echo '<td><span class=\'badge badge-warning\'>' . $approval['status'] . '</span></td>';
            } elseif ($approval['status'] === 'approved') {
                echo '<td><span class=\'badge badge-success\'>' . $approval['status'] . '</span></td>';
            } elseif ($approval['status'] === 'rejected') {
                echo '<td><span class=\'badge badge-danger\'>' . $approval['status'] . '</span></td>';
            }

            echo '<td>' . '2 days' . '</td>';
            echo '<td>' . date('m/d/Y g:i A', strtotime($approval['time_requested'])) . '</td>';

            // Checks if the time_approved and time_rejected columns are not null before passing to the function.
            if ($approval['time_approved'] && $approval['time_rejected'] !== null) {
                echo '<td>' . date('m/d/Y g:i A', strtotime($approval['time_approved'])) . '</td>';
                echo '<td>' . date('m/d/Y g:i A', strtotime($approval['time_rejected'])) . '</td>';
            } else {
                echo '<td></td>';
                echo '<td></td>';
            }

            echo '</tr>';
        }
    } catch (Exception $e) {
        throw new Exception('Fetch Approval Data Failed. Error: ' . $e->getMessage());
    }
}

function displayRequestToAdmin(object $pdo): void {
    try {
        // Iterates over the approval requests and displays them in a table.
        foreach (displayApprovalRequest($pdo) as $approval) {
            echo '<tr>';
            echo '<td>' . $approval['organization'] . '</td>';
            echo '<td>' . $approval['venue_name'] . '</td>';
            echo '<td>' . $approval['purpose'] . '</td>';

            // Checks the status of the approval and displays a badge with the corresponding color.
            if ($approval['status'] === 'pending') {
                echo '<td><span class=\'badge badge-warning\'>' . $approval['status'] . '</span></td>';
            } elseif ($approval['status'] === 'approved') {
                echo '<td><span class=\'badge badge-success\'>' . $approval['status'] . '</span></td>';
            } elseif ($approval['status'] === 'rejected') {
                echo '<td><span class=\'badge badge-danger\'>' . $approval['status'] . '</span></td>';
            }

            echo '<td>' . '2 days' . '</td>';
            echo '<td>' . date('m/d/Y g:i A', strtotime($approval['time_requested'])) . '</td>';

            // Checks if the time_approved and time_rejected columns are not null before passing to the function.
            if ($approval['time_approved'] && $approval['time_rejected'] !== null) {
                echo '<td>' . date('m/d/Y g:i A', strtotime($approval['time_approved'])) . '</td>';
                echo '<td>' . date('m/d/Y g:i A', strtotime($approval['time_rejected'])) . '</td>';
            } else {
                echo '<td></td>';
                echo '<td></td>';
            }

            echo '<td>' . 'Allester Corton' . '</td>';
            echo '<td>
                <button class="btn btn-primary btn-sm approveBtntn"><i class="bi bi-pen-fill"></i> Edit</button>,
                <button class="btn btn-danger btn-sm disapproveBtn"><i class="bi bi-trash-fill"></i> Delete</button>
            </td>';

            echo '</tr>';
        }
    } catch (Exception $e) {
        throw new Exception('Fetch Approval Data Failed. Error: ' . $e->getMessage());
    }
}

function displayApprovers(object $pdo): array {
    try {
        $fetch_query = 'SELECT * FROM approvers;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch Venue Query Failed. Error: ' . $e->getMessage());
    }
}

function displayApproversInfo(object $pdo): void {
    try {
        // Iterates over the approvers lists and displays them in a table.
        foreach (displayApprovers($pdo) as $approver) {
            echo '<tr>';
            echo '<td>' . $approver['id'] . '</td>';
            echo '<td>' . $approver['first_name'] . '</td>';
            echo '<td>' . $approver['last_name'] . '</td>';
            echo '<td>' . $approver['email'] . '</td>';
            echo '<td>' . $approver['phone'] . '</td>';
            echo '<td>image</td>';
            echo '<td>' . $approver['role'] . '</td>';

            // Checks the status of the approvers and displays a badge with the corresponding color.
            if ($approver['status'] === 'active') {
                echo '<td><span class=\'badge badge-success\'>' . $approver['status'] . '</span></td>';
            }elseif ($approver['status'] === 'inactive') {
                echo '<td><span class=\'badge badge-danger\'>' . $approver['status'] . '</span></td>';
            }
            echo '<td>
                    <button class="btn btn-secondary btn-sm approver_details"><i class="bi bi-search"></i></button>
                    <button class="btn btn-primary btn-sm editApproverbtn"><i class="bi bi-pen-fill"></i></button>
                    <button class="btn btn-danger btn-sm deleteApprover_acc"><i class="bi bi-trash-fill"></i></button>
                </td>';
            echo '</tr>';
        }
    } catch (Exception $e) {
        throw new Exception('Fetch Customer Data Failed. error: ' . $e->getMessage());
    }
}