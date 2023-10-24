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
 * Create customer request.
 *
 * @param object $pdo The database connection.
 * @param int $customer_id The ID of the customer who is creating the request.
 * @param string $event_name The name of the event.
 * @param string $organization The organization that is hosting the event.
 * @param string $description A description of the event.
 * @param string $event_type The type of event (e.g., meeting, conference, party).
 * @param string $venue_name The name of the venue where the event will be held.
 * @param string $serializedEquipments A comma-separated string of equipment IDs that are needed for the event.
 * @param string $event_started The start date and time of the event.
 * @param string $event_ended The end date and time of the event.
 *
 * @return bool Returns true if the customer request is successfully created, otherwise false.
 * @throws Exception If there was an error querying the database.
 */

function createCustomerRequest(object $pdo, int $customer_id, string $event_name, 
    string $organization, string $description, string $event_type, string $venue_name, 
    string $serializedEquipments, string $event_started, string $event_ended): bool
{
    try {
         // Start a transaction.
        $pdo->beginTransaction();

         // Create the customer request.
        $create_sql = <<<'SQL'
            INSERT INTO customer_requests (organization, venue_name, description, customer_id, event_name, event_type, equipments, event_started, event_ended)
            VALUES (:organization, :venue_name, :description, :customer_id, :event_name, :event_type, :equipments, :event_started, :event_ended);
        SQL;

        $stmt = $pdo->prepare($create_sql);
        $stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_STR);
        $stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $stmt->bindParam(':equipments', $serializedEquipments, PDO::PARAM_STR);
        $stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);

        if (!$stmt->execute()) {
             // Roll back the transaction and throw an exception.
            $pdo->rollback();
            throw new Exception('Create Customer Request Query Failed. Error: ' . $e->getMessage());
        }
        //set the customer request Time
        $dateTime = new DateTime();
        $customerRequestTime = $dateTime->format('Y-m-d H:i:s');

         // Get the ID of the newly created customer request.
        $customer_request_id = $pdo->lastInsertId();

         // Update the customer's last_request timestamp.
        $update_sql = <<<'SQL'
            UPDATE customers
            SET last_request = :last_request
            WHERE customer_id = :customer_id;
        SQL;

        $stmt = $pdo->prepare($update_sql);
        $stmt->bindParam(':last_request', $customerRequestTime, PDO::PARAM_STR);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_STR);

        if (!$stmt->execute()) {
             // Roll back the transaction and throw an exception.
            $pdo->rollback();
            throw new Exception('Update Customer Last Request Query Failed. Error: ' . $e->getMessage());
        }

         // Commit the transaction.
        $pdo->commit();

         // Return true if the customer request was created successfully.
        return true;
    } catch (Exception $e) {
         // Roll back the transaction if an exception is thrown.
        $pdo->rollback();

         // Throw the exception.
        throw new Exception('Create Customer Request Failed. Error: ' . $e->getMessage());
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
        throw new Exception('Get Customer Pending Requests Query Failed. Error: ' . $e->getMessage());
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
        throw new Exception('Get Customer Requests Query Failed. Error: ' . $e->getMessage());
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
        throw new Exception('Approve Customer Request Query Failed. Error: ' . $e->getMessage());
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
function rejectCustomerRequest(object $pdo, int $reject_id, int $approver_id): bool {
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
        $stmt->bindParam(':id', $reject_id, PDO::PARAM_INT);
        $stmt->bindParam(':approver_id', $approver_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Reject Customer Request Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Get customer request by Id.
 *
 * @param object $pdo The database connection.
 *
 * @return array|null
 * @throws Exception If there was an error querying the database.
 */
function getCustomerRequestById(object $pdo): array {
    try {
        $customer_id = $_SESSION['customer_id'];

        $sql = 'SELECT * FROM customer_requests WHERE customer_id = :customer_id;';

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
<<<<<<< HEAD
    } catch (Exception $e) {
        throw new Exception('Get Customer Request Query Failed. Error: ' . $e->getMessage());
=======
        } catch (Exception $e) {
        throw new Exception('Get Customer Request Query Failed. Error: ' . $e->getMessage());
        }
>>>>>>> parent of e8cf8ab (folder, file, code rename and fixes.)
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
        $fetch_query = 'SELECT first_name, last_name FROM customer_requests WHERE id = :approver_id;';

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