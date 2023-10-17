<?php

declare(strict_types=1);

/**
 * Create Department request.
 * 
 * @param object $pdo The database connection.
 * @param string $organization The organization input.
 * @param string $venue The venue input.
 * @param string $purpose The purpose input.
 * @param string $Department_id The hidden Id input.
 *
 * @return bool Returns true if the Department request is successfully created, otherwise false.
 * @throws Exception If there was an error querying the database.
 */

function createDepartmentRequest(object $pdo, string $organization, string $venue, string $purpose , int $department_id): bool{
    try {
        $create_sql = <<<'SQL'
            INSERT INTO department_requests (organization, venue_name, purpose, department_id)
            VALUES (:organization, :venue_name, :purpose, :department_id);
        SQL;
    
        $stmt = $pdo->prepare($create_sql);
        $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $stmt->bindParam(':venue_name', $venue, PDO::PARAM_STR);
        $stmt->bindParam(':purpose', $purpose, PDO::PARAM_STR);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        $pdo->rollback();
        throw new Exception('Create Department Request Query Failed. Error: ' . $e->getMessage());
    }
}
    
/**
 * Get Department pending requests.
 *
 * @param object $pdo The database connection.
 * 
 * @return array|null Returns the Department pending requests data if the query is successful, otherwise null.
 * @throws Exception If there was an error querying the database.
 */
function getDepartmentPendingRequests(object $pdo): array {
    try {
        $status = 'pending';

        $get_sql = 'SELECT * FROM department_requests where status = :status;';

        $stmt = $pdo->prepare($get_sql);
        $stmt = $pdo->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Get Department Pending Requests Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Get Department requests.
 *
 * @param object $pdo The database connection.
 * 
 * @return array|null Returns the Department requests data if the query is successful, otherwise null.
 * @throws Exception If there was an error querying the database.
 */
function getDepartmentRequests(object $pdo): array {
    try {
        $get_sql = 'SELECT * FROM department_requests;';
        
        $stmt = $pdo->prepare($get_sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Get Department Requests Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Approve Department request.
 *
 * @param object $pdo The database connection.
 * @param int $approve_id The hidden Id input.
 * @param int $approve_id The pprover Id session.
 *
 * @return bool Returns true if Department request is approved, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function approveDepartmentRequest(object $pdo, int $approve_id, int $approver_id): bool {
    try {
        $new_status = 'approved';
        $time_approved = 'CURRENT_TIMESTAMP';

        $sql = <<<'SQL'
            UPDATE dpartment_requests
            SET status = :new_status, time_approved = :time_approved, approver_id = :approver_id
            WHERE department_id = :approve_id;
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
        throw new Exception('Approve Department Request Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Dissapprove Department request.
 * 
 * @param object $pdo The database connection.
 * @param int $dissapprove_id The hidden Id input.
 *
 * @return bool Returns true if Department request is rejected, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function dissapproveDepartmentRequest(object $pdo, int $dissapprove_id, int $approver_id): bool {
    try {
        $new_status = 'rejected';
        $time_dissapproved = 'CURRENT_TIMESTAMP';

        $sql = <<<'SQL'
            UPDATE department_requests
            SET status = :new_status, time_rejected = :time_rejected, approver_id = :approver_id
            WHERE department_id = :id;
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
        throw new Exception('Reject Department Request Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Get Department request by Id.
 *
 * @param object $pdo The database connection.
 *
 * @return void
 * @throws Exception If there was an error querying the database.
 */
function getDepartmentRequestById(object $pdo): array {
        try {
            $department_id = $_SESSION['department_id'];
    
            $sql = 'SELECT * FROM department_requests WHERE department_id = :department_id;';
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
            $stmt->execute();
    
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception('Get Department Request Query Failed. Error: ' . $e->getMessage());
        }
    }
    

/**
 * Get approver name.
 *
 * @param object $pdo The database connection.
 * @param object $pdo The approver Id.
 *
 * @return string The full name of the approver, otherwise empty string.
 * @throws Exception If there was an error querying the database.
 */
function getApproverName(object $pdo, int $approver_id): string {
    try {
        $fetch_query = 'SELECT first_name, last_name FROM department_users WHERE id = :approver_id;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->bindParam(':approver_id', $approver_id);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $fullname = $result['first_name'] . ' ' . $result['last_name'];

        return $fullname;
    } catch (Exception $e) {
        throw new Exception('Get Approver Name Query Failed. Error: ' . $e->getMessage());
    }
}