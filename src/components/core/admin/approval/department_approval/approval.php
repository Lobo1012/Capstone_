<?php

declare(strict_types=1);

function serializeSelectedEquipments($selectedEquipments) {
    /**
     * This function serializes an array of selected equipment IDs into a comma-separated string.
     *
     * @param array $selectedEquipments An array of selected equipment IDs.
     * @return string A comma-separated string of selected equipment IDs.
     */
    $serializedEquipments = implode(',', $selectedEquipments);
    return $serializedEquipments;
}

/**
 * Create Department request.
 *
 * @param object $pdo The database connection.
 * @param int $department_id The ID of the Department who is creating the request.
 * @param string $event_name The name of the event.
 * @param string $organization The organization that is hosting the event.
 * @param string $description A description of the event.
 * @param string $event_type The type of event (e.g., meeting, conference, party).
 * @param string $venue_name The name of the venue where the event will be held.
 * @param string $serializedEquipments A comma-separated string of equipment IDs that are needed for the event.
 * @param string $event_started The start date and time of the event.
 * @param string $event_ended The end date and time of the event.
 *
 * @return bool Returns true if the Department request is successfully created, otherwise false.
 * @throws Exception If there was an error querying the database.
 */

function createDepartmentRequest(object $pdo, int $department_id, string $event_name, 
    string $organization, string $description, string $event_type, string $venue_name, 
    string $serializedEquipments, string $event_started, string $event_ended): bool
{
    try {
         // Start a transaction.
        $pdo->beginTransaction();

         // Create the Department request.
        $create_sql = <<<'SQL'
            INSERT INTO department_requests (organization, venue_name, description, department_id, event_name, event_type, equipments, event_started, event_ended)
            VALUES (:organization, :venue_name, :description, :department_id, :event_name, :event_type, :equipments, :event_started, :event_ended);
        SQL;

        $stmt = $pdo->prepare($create_sql);
        $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_STR);
        $stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $stmt->bindParam(':equipments', $serializedEquipments, PDO::PARAM_STR);
        $stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);

        if (!$stmt->execute()) {
             // Roll back the transaction and throw an exception.
            $pdo->rollback();
            throw new Exception('Create Department Request Query Failed. Error: ' . $e->getMessage());
        }
        //set the Department request Time
        $dateTime = new DateTime();
        $DepartmentRequestTime = $dateTime->format('Y-m-d H:i:s');

         // Get the ID of the newly created Department request.
        $Department_request_id = $pdo->lastInsertId();

         // Update the Department's last_request timestamp.
        $update_sql = <<<'SQL'
            UPDATE department_users
            SET last_request = :last_request
            WHERE department_id = :department_id;
        SQL;

        $stmt = $pdo->prepare($update_sql);
        $stmt->bindParam(':last_request', $DepartmentRequestTime, PDO::PARAM_STR);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_STR);

        if (!$stmt->execute()) {
             // Roll back the transaction and throw an exception.
            $pdo->rollback();
            throw new Exception('Update Department Last Request Query Failed. Error: ' . $e->getMessage());
        }

         // Commit the transaction.
        $pdo->commit();

         // Return true if the Department request was created successfully.
        return true;
    } catch (Exception $e) {
         // Roll back the transaction if an exception is thrown.
        $pdo->rollback();

         // Throw the exception.
        throw new Exception('Create Department Request Failed. Error: ' . $e->getMessage());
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
            UPDATE department_requests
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
function rejectDepartmentRequest(object $pdo, int $reject_id, int $approver_id): bool {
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
        $stmt->bindParam(':id', $reject_id, PDO::PARAM_INT);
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
        $fetch_query = 'SELECT first_name, last_name FROM approvers WHERE approver_id = :approver_id;';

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