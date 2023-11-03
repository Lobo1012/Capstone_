<?php

declare(strict_types=1);

/**
 * Serialize an array of selected equipments into a comma-separated string.
 *
 * @param array $selected_equipments An array of selected equipments to be serialized.
 * @return string The serialized string containing selected equipments separated by commas.
 */
function serializeSelectedEquipments(array $selected_equipments): string {
    $serialized_equipments = implode(',', $selected_equipments);
    return $serialized_equipments;
}

/**
 * Create department request.
 *
 * @param object $pdo The database connection.
 * @param int $department_id The ID of the department who is creating the request.
 * @param string $event_name The name of the event.
 * @param string $organization The organization that is hosting the event.
 * @param string $description A description of the event.
 * @param string $event_type The type of event (e.g., meeting, conference, party).
 * @param string $venue_name The name of the venue where the event will be held.
 * @param string $serialized_equipments A comma-separated string of equipment IDs that are needed for the event.
 * @param string $event_started The start date and time of the event.
 * @param string $event_ended The end date and time of the event.
 *
 * @return bool Returns true if the department request is successfully created, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function createDepartmentRequest(
    object $pdo,
    int $department_id,
    string $event_name, 
    string $organization,
    string $description,
    string $event_type,
    string $venue_name, 
    string $event_started,
    string $event_ended,
    string $serializedEquipments
): bool {
    $date_time = new DateTime();
    $department_request_time = $date_time->format('Y-m-d H:i:s');

    try {
        $pdo->beginTransaction();

        $insert_query = <<<'SQL'
            INSERT INTO department_requests 
            (department_id, event_name, organization, description, 
            event_type, venue_name, event_started, event_ended, equipments)
            VALUES (:department_id, :event_name, :organization, :description, 
            :event_type, :venue_name, :event_started, :event_ended, :equipments);
        SQL;

        $update_query = <<<'SQL'
            UPDATE department_users
            SET last_request = :last_request
            WHERE department_id = :department_id;
        SQL;

        $insert_stmt = $pdo->prepare($insert_query);
        $update_stmt = $pdo->prepare($update_query);

        $insert_stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $insert_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $insert_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $insert_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
        $insert_stmt->bindParam(':equipments', $serializedEquipments, PDO::PARAM_STR);

        $update_stmt->bindParam(':last_request', $department_request_time, PDO::PARAM_STR);
        $update_stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);

        $insert_success = $insert_stmt->execute();
        $update_success = $update_stmt->execute();

        if ($insert_success && $update_success) {
            $pdo->commit();
            return true;
        }
        return false;
    } catch (Exception $e) {
        $pdo->rollback();
        throw new Exception('Create department request failed. Error: ' . $e->getMessage());
    }
}

/**
 * Get department pending requests.
 *
 * @param object $pdo The database connection.
 * 
 * @return array An array of department pending requests. An empty array if no records are found.
 * @throws Exception If there was an error querying the database.
 */
function getDepartmentPendingRequests(object $pdo): array {
    $status = 'pending';

    try {
        $get_query = 'SELECT * FROM department_requests WHERE status = :status;';

        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department pending requests query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Retrieve approved department requests from the database.
 *
 * @param PDO $pdo The PDO database connection.
 * @return array An array of approved department requests.
 * @throws Exception if there's an error in the query execution or transaction.
 */
function getDepartmentApprovedRequests(object $pdo): array {
    $status = 'approved';

    try {
        $get_query = 'SELECT * FROM department_requests WHERE status = :status;';

        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department approved requests query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Gets all department rejected requests.
 *
 * @param object $pdo A PDO instance.
 * @return array An array of department rejected requests.
 * @throws Exception If the query fails.
 */
function getDepartmentRejectedRequests(object $pdo): array {
    $status = 'rejected';

    try {
        $get_query = 'SELECT * FROM department_requests WHERE status = :status;';

        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department rejected requests query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Get department pending requests.
 *
 * @param object $pdo The database connection.
 * 
 * @return array An array of department requests. An empty array if no records are found.
 * @throws Exception If there was an error querying the database.
 */
function getDepartmentRequests(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM department_requests;';

        $get_stmt = $pdo->prepare($get_query);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department requests query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Approve department request.
 *
 * @param object $pdo The database connection.
 * @param int $approve_id The hidden Id input.
 * @param int $approve_id The pprover Id session.
 *
 * @return bool Returns true if department request is approved, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function approveDepartmentRequest(object $pdo, int $approve_id, int $approver_id, string $approval_token): bool {
    $new_status = 'approved';
    $time_approved = date('Y-m-d H:i:s');
    
    try {    
        $update_query = <<<'SQL'
            UPDATE department_requests
            SET status = :new_status, time_approved = :time_approved, approve_token = :approval_token, approver_id = :approver_id
            WHERE request_id = :approve_id;
        SQL;
    
        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->bindParam(':approve_id', $approve_id, PDO::PARAM_INT);
        $update_stmt->bindParam(':new_status', $new_status, PDO::PARAM_STR);
        $update_stmt->bindParam(':time_approved', $time_approved, PDO::PARAM_STR);
        $update_stmt->bindParam(':approval_token', $approval_token, PDO::PARAM_STR);
        $update_stmt->bindParam(':approver_id', $approver_id, PDO::PARAM_INT);
        $update_success = $update_stmt->execute();
    
        if ($update_success) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Approving request failed. Error: ' . $e->getMessage());
    }
}

/**
 * Dissapprove department request.
 * 
 * @param object $pdo The database connection.
 * @param int $dissapprove_id The hidden Id input.
 *
 * @return bool Returns true if department request is rejected, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function rejectDepartmentRequest(object $pdo, int $reject_id, int $approver_id): bool {
    $new_status = 'rejected';
    $time_rejected = date('Y-m-d H:i:s');

    try {    
        $update_query = <<<'SQL'
            UPDATE department_requests
            SET status = :new_status, time_rejected = :time_rejected, approver_id = :approver_id
            WHERE request_id = :reject_id;
        SQL;
    
        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->bindParam(':reject_id', $reject_id, PDO::PARAM_INT);
        $update_stmt->bindParam(':new_status', $new_status, PDO::PARAM_STR);
        $update_stmt->bindParam(':time_rejected', $time_rejected, PDO::PARAM_STR);
        $update_stmt->bindParam(':approver_id', $approver_id, PDO::PARAM_INT);
        $update_success = $update_stmt->execute();
    
        if ($update_success) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Rejecting request failed. Error: ' . $e->getMessage());
    }
}
    

/**
 * Get department request by Id.
 *
 * @param object $pdo The database connection.
 *
 * @return array An array of specific department requests. An empty array if no records are found.
 * @throws Exception If there was an error querying the database.
 */
function getDepartmentRequestById(object $pdo): array {
    $department_id = $_SESSION['department_id'];
    
    try {
        $get_query = 'SELECT * FROM department_requests WHERE department_id = :department_id;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department request query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Get approver name.
 *
 * @param object $pdo The database connection.
 * @param int $approver_id The approver Id.
 *
 * @return string The full name of the approver, otherwise empty string.
 * @throws Exception If there was an error querying the database.
 */
function getApproverName(object $pdo, int $approver_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM approvers WHERE approver_id = :approver_id;';

        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':approver_id', $approver_id);

        if ($get_stmt->execute()) {
            $get_success = $get_stmt->fetch(PDO::FETCH_ASSOC);

            if ($get_success) {
                $fullname = $get_success['first_name'] . ' ' . $get_success['last_name'];
                return $fullname;
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get approver name query failed. Error: ' . $e->getMessage());
    }
}


/**
 * Get approver name.
 *
 * @param object $pdo The database connection.
 * @param int $approver_id The approver Id.
 *
 * @return string The full name of the approver, otherwise empty string.
 * @throws Exception If there was an error querying the database.
 */
function getDepartmentName(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM department_users WHERE department_id = :department_id;';

        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':department_id', $department_id);

        if ($get_stmt->execute()) {
            $get_success = $get_stmt->fetch(PDO::FETCH_ASSOC);

            if ($get_success) {
                $fullname = $get_success['first_name'] . ' ' . $get_success['last_name'];
                return $fullname;
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get department name query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Gets the email address of the department with the given ID.
 *
 * @param object $pdo The PDO object.
 * @param int $departmentId The ID of the department.
 *
 * @return string The department's email address, or an empty string if the department could not be found.
 *
 * @throws Exception If the department query fails.
 */
function getDepartmentEmail(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT email FROM department_users WHERE department_id = :department_id;';

        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':department_id', $department_id);

        if ($get_stmt->execute()) {
            $get_success = $get_stmt->fetch(PDO::FETCH_ASSOC);

            if ($get_success) {
                $email = $get_success['email'];
                return $email;
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get department name query failed. Error: ' . $e->getMessage());
    }
}