<?php

declare(strict_types=1);

/**
 * Create customer request.
 * 
 * @param object $pdo The database connection.
 * @param string $organization The organization input.
 * @param string $venue The venue input.
 * @param string $purpose The purpose input.
 * @param string $customer_id The hidden Id input.
 *
 * @return bool Returns true if the customer request is successfully created, otherwise false.
 * @throws Exception If there was an error querying the database.
 */

function createCustomerRequest(object $pdo, string $organization, string $venue, string $purpose , int $customer_id): bool{
    try {
        $pdo->beginTransaction();

        $create_sql = <<<'SQL'
            INSERT INTO customer_requests (organization, venue_name, purpose, customer_id)
            VALUES (:organization, :venue_name, :purpose, :customer_id);
        SQL;
    
        $stmt = $pdo->prepare($create_sql);
        $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':purpose', $purpose, PDO::PARAM_STR);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_STR);

        if (!$stmt->execute()) {
            $pdo->rollback();
            return false;
        }
    
        $sql = <<<'SQL'
            INSERT INTO approvals (organization, venue_name, purpose)
            VALUES (:organization, :venue_name, :purpose);
        SQL;
    
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':purpose', $purpose, PDO::PARAM_STR);
    
        if (!$stmt->execute()) {
            $pdo->rollback();
            return false;
        }

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollback();
        throw new Exception('Create Approval Query Failed. Error: ' . $e->getMessage());
    }
}
    
/**
 * Get customer pending requests.
 *
 * @param object $pdo The database connection.
 * 
 * @return array|null Returns the customer pending requests data if the query is successful, otherwise null.
 * @throws Exception If there was an error querying the database.
 */
function getCustomerPendingRequests(object $pdo): array {
    try {
        $status = 'pending';

        $get_sql = 'SELECT * FROM customer_requests where status = :status;';

        $stmt = $pdo->prepare($get_sql);
        $stmt = $pdo->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Read Approval Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Get customer requests.
 *
 * @param object $pdo The database connection.
 * 
 * @return array|null Returns the customer requests data if the query is successful, otherwise null.
 * @throws Exception If there was an error querying the database.
 */
function getCustomerRequests(object $pdo): array {
    try {
        $get_sql = 'SELECT * FROM customer_requests;';
        
        $stmt = $pdo->prepare($get_sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Read Approval Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Approve customer request.
 *
 * @param object $pdo The database connection.
 * @param int $approve_id The hidden Id input.
 * @param int $approve_id The pprover Id session.
 *
 * @return bool Returns true if customer request is approved, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function approveCustomerRequest(object $pdo, int $approve_id, int $approver_id): bool {
    try {
        $new_status = 'approved';
        $time_approved = 'CURRENT_TIMESTAMP';

        $sql = <<<'SQL'
            UPDATE customer_requests
            SET status = :new_status, time_approved = :time_approved, approver_id = :approver_id
            WHERE customer_id = :approve_id;
        SQL;

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':new_status',  $new_status, PDO::PARAM_STR);
        $stmt->bindParam(':time_approved',  $time_approved, PDO::PARAM_STR);
        $stmt->bindParam(':approve_id', $approve_id, PDO::PARAM_INT);
        $stmt->bindParam(':approver_id', $approver_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Approving Approval Request Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Dissapprove customer request.
 * 
 * @param object $pdo The database connection.
 * @param int $dissapprove_id The hidden Id input.
 *
 * @return bool Returns true if customer request is rejected, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function dissapproveCustomerRequest(object $pdo, int $dissapprove_id, int $approver_id): bool {
    try {
        $new_status = 'rejected';
        $time_dissapproved = 'CURRENT_TIMESTAMP';

        $sql = <<<'SQL'
            UPDATE customer_requests
            SET status = :new_status, time_rejected = :time_rejected, approver_id = :approver_id
            WHERE customer_id = :id;
        SQL;

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':new_status',  $new_status, PDO::PARAM_STR);
        $stmt->bindParam(':time_rejected',  $time_dissapproved, PDO::PARAM_STR);
        $stmt->bindParam(':id', $dissapprove_id, PDO::PARAM_INT);
        $stmt->bindParam(':approver_id', $approver_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Approving Approval Request Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Get customer request by Id.
 *
 * @param object $pdo The database connection.
 *
 * @return void
 * @throws Exception If there was an error querying the database.
 */
function getCustomerRequestById(object $pdo): array {
    try {
        $customer_id = $_SESSION['customer_id'];

        $sql = 'SELECT * FROM customer_requests WHERE customer_id = :customer_id;';
        
        $stmt = $pdo->prepare($sql);
        $stmt = $pdo->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Read Approval Query Failed. Error: ' . $e->getMessage());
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