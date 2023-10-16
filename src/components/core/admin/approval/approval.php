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

function createCustomerApprovalRequest(object $pdo, string $organization, string $venue, string $purpose , int $customer_id): bool {
    try {
      // Start a new transaction
        $pdo->beginTransaction();
    
        // Insert into the customer_requests table
        $sql = <<<'SQL'
            INSERT INTO customer_requests (organization, venue_name, purpose, customer_id)
            VALUES (:organization, :venue_name, :purpose, :customer_id);
        SQL;
    
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':purpose', $purpose, PDO::PARAM_STR);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_STR);
    
        if (!$stmt->execute()) {
            // Roll back the transaction
            $pdo->rollback();
            return false;
        }
    
        // Insert into the approvals table
        $sql = <<<'SQL'
            INSERT INTO approvals (organization, venue_name, purpose)
            VALUES (:organization, :venue_name, :purpose);
        SQL;
    
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':purpose', $purpose, PDO::PARAM_STR);
    
        if (!$stmt->execute()) {
            // Roll back the transaction
            $pdo->rollback();
            return false;
        }
    
        // Commit the transaction
        $pdo->commit();
    
        return true;
        } catch (Exception $e) {
        // Roll back the transaction
        $pdo->rollback();
    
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
        $sql = 'SELECT * FROM approvals where status = "pending";';
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Read Approval Query Failed. Error: ' . $e->getMessage());
    }
}


function displayApprovals(object $pdo): array {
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
 * Displays approval requests for the approver.
 *
>>>>>>> f26a3c9b52fe5d7e1ef09a05d8431db5da2fb003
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
            echo '<td>' . $approval['id'] . '</td>';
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

            

            echo '<td>' .$_SESSION['approver'] = $_SESSION['approver_name']. '</td>';
            echo '<td>
            <button type="submit" class="btn btn-success btn-sm approve mx-1 approveBtn" title="Approve"><i class="bi bi-hand-thumbs-up-fill"></i></button>
            <button type="submit" class="btn btn-danger btn-sm approve mx-1 disapproveBtn" title="Dissapprove"><i class="bi bi-hand-thumbs-down-fill"></i></button>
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
function displayCustomerRequests(object $pdo): array {
    try {
        $sql = 'SELECT * FROM customer_requests where customer_id = "'.$_SESSION['customer_id'].'";';
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Read Approval Query Failed. Error: ' . $e->getMessage());
    }
}


function displayRequestToCustomers(object $pdo): void {
    try {
        // Iterates over the approval requests and displays them in a table.
        foreach (displayCustomerRequests($pdo) as $approvalRequest) {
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

            echo '</tr>';
        }
    } catch (Exception $e) {
        throw new Exception('Fetch Approval Request Data Failed. Error: ' . $e->getMessage());
    }
}

function displayApprovalsToAdmin(object $pdo): void {
    try {
        // Iterates over the approval requests and displays them in a table.
        foreach (displayApprovals($pdo) as $approval) {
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
            // Display the approver name.
            $approver_id = $approval['approver_id'];
            if ($approver_id === null) {
                $approver_name = 'N/A';
            } else {
                $approver_name = getApproverName($pdo, $approver_id);
            }
            echo '<td>' . $approver_name . '</td>';

            echo '</tr>';
        }
    } catch (Exception $e) {
        throw new Exception('Fetch Approval Data Failed. Error: ' . $e->getMessage());
    }
}
function getApproverName(object $pdo, int $approver_id): string {
    try {
        $fetch_query = 'SELECT name FROM approvers WHERE id = :approver_id;';
    
        $stmt = $pdo->prepare($fetch_query);
        $stmt->bindParam(':approver_id', $approver_id);
        $stmt->execute();
    
        $approver_name = $stmt->fetchColumn();
    
        return $approver_name;
        } catch (Exception $e) {
        throw new Exception('Fetch Approver Name Failed. Error: ' . $e->getMessage());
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