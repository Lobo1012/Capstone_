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
 * Create customer request.
 *
 * @param object $pdo The database connection.
 * @param int $customer_id The ID of the customer who is creating the request.
 * @param string $event_name The name of the event.
 * @param string $organization The organization that is hosting the event.
 * @param string $description A description of the event.
 * @param string $event_type The type of event (e.g., meeting, conference, party).
 * @param string $venue_name The name of the venue where the event will be held.
 * @param string $serialized_equipments A comma-separated string of equipment IDs that are needed for the event.
 * @param string $event_started The start date and time of the event.
 * @param string $event_ended The end date and time of the event.
 *
 * @return bool Returns true if the customer request is successfully created, otherwise false.
 * @throws Exception If there was an error querying the database.
 */

function createCustomerRequest(
    object $pdo,
    int $customer_id,
    string $event_name, 
    string $organization,
    string $description,
    string $event_type,
    string $venue_name,
    string $event_started,
    string $event_ended,
    string $event_duration,
    int $venueRentalFee,
    string $serializedEquipments,
    int $equipmentTotalPrice,
    int $totalPayment
    
): bool {
    $date_time = new DateTime();
    $customer_request_time = $date_time->format('Y-m-d H:i:s');

    try {
        $pdo->beginTransaction();

        $insert_query = <<<'SQL'
            INSERT INTO customer_requests 
            (customer_id, event_name, organization, 
            description, event_type, venue_name, event_started, 
            event_ended, event_duration, venueTotal_fee, equipments,
            totalEquipmentFee, totalPaymetFee  )
            VALUES 
            (:customer_id, :event_name, :organization, 
            :description, :event_type, :venue_name, :event_started, 
            :event_ended, :event_duration, :venueRentalFee, :equipments,
            :totalEquipmentFee, :totalPaymetFee  );
        SQL;

        $update_query = <<<'SQL'
            UPDATE customers
            SET last_request = :last_request
            WHERE customer_id = :customer_id;
        SQL;

        $insert_stmt = $pdo->prepare($insert_query);
        $update_stmt = $pdo->prepare($update_query);

        $insert_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $insert_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $insert_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $insert_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_duration', $event_duration, PDO::PARAM_STR);
        $insert_stmt->bindParam(':venueRentalFee', $venueRentalFee, PDO::PARAM_INT);
        $insert_stmt->bindParam(':equipments', $serializedEquipments, PDO::PARAM_STR);
        $insert_stmt->bindParam(':totalEquipmentFee', $equipmentTotalPrice, PDO::PARAM_INT);
        $insert_stmt->bindParam(':totalPaymetFee', $totalPayment, PDO::PARAM_INT);

        $update_stmt->bindParam(':last_request', $customer_request_time, PDO::PARAM_STR);
        $update_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);

        $insert_success = $insert_stmt->execute();
        $update_success = $update_stmt->execute();

        if ($insert_success && $update_success) {
            $pdo->commit();
            return true;
        }
        return false;
    } catch (Exception $e) {
        $pdo->rollback();
        throw new Exception('Create customer request failed. Error: ' . $e->getMessage());
    }
}

/**
 * Get customer pending requests.
 *
 * @param object $pdo The database connection.
 * 
 * @return array An array of customer pending requests. An empty array if no records are found.
 * @throws Exception If there was an error querying the database.
 */
function getCustomerPendingRequests(object $pdo): array {
    $status = 'pending';

    try {
        $get_query = 'SELECT * FROM customer_requests WHERE status = :status;';

        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer pending requests query failed. Error: ' . $e->getMessage());
    }
}

function getCustomerApprovedRequests(object $pdo): array {
    $status = 'approved';

    try {
        $get_query = 'SELECT * FROM customer_requests WHERE status = :status;';

        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer approved requests query failed. Error: ' . $e->getMessage());
    }
}

function getCustomerRejectedRequests(object $pdo): array {
    $status = 'rejected';

    try {
        $get_query = 'SELECT * FROM customer_requests WHERE status = :status;';

        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer rejected requests query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Get customer pending requests.
 *
 * @param object $pdo The database connection.
 * 
 * @return array An array of customer requests. An empty array if no records are found.
 * @throws Exception If there was an error querying the database.
 */
function getCustomerRequests(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM customer_requests;';

        $get_stmt = $pdo->prepare($get_query);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer requests query failed. Error: ' . $e->getMessage());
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
function approveCustomerRequest(object $pdo, int $approve_id, int $approver_id, string $approval_token): bool {
    $new_status = 'approved';
    $time_approved = date('Y-m-d H:i:s');
    
    try {    
        $update_query = <<<'SQL'
            UPDATE customer_requests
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
 * Dissapprove customer request.
 * 
 * @param object $pdo The database connection.
 * @param int $dissapprove_id The hidden Id input.
 *
 * @return bool Returns true if customer request is rejected, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function rejectCustomerRequest(object $pdo, int $reject_id, int $approver_id): bool {
    $new_status = 'rejected';
    $time_rejected = date('Y-m-d H:i:s');

    try {
        $update_query = <<<'SQL'
            UPDATE customer_requests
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
 * Get customer request by Id.
 *
 * @param object $pdo The database connection.
 *
 * @return array An array of specific customer requests. An empty array if no records are found.
 * @throws Exception If there was an error querying the database.
 */
function getCustomerRequestById(object $pdo): array {
    $customer_id = $_SESSION['customer_id'];
    
    try {
        $get_query = 'SELECT * FROM customer_requests WHERE customer_id = :customer_id;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer request query failed. Error: ' . $e->getMessage());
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
function getCustomerName(object $pdo, int $customer_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM customers WHERE customer_id = :customer_id;';

        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':customer_id', $customer_id);

        if ($get_stmt->execute()) {
            $get_success = $get_stmt->fetch(PDO::FETCH_ASSOC);

            if ($get_success) {
                $fullname = $get_success['first_name'] . ' ' . $get_success['last_name'];
                return $fullname;
            }
        }
        return '';
    } catch (Exception $e) {
        $pdo->rollback();
        throw new Exception('Get customer name query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Gets the email address of the customer with the given ID.
 *
 * @param object $pdo The PDO object.
 * @param int $customerId The ID of the customer.
 *
 * @return string The customer's email address, or an empty string if the customer could not be found.
 *
 * @throws Exception If the customer query fails.
 */
function getCustomerEmail(object $pdo, int $customer_id): string {
    try {
        $get_query = 'SELECT email FROM customers WHERE customer_id = :customer_id;';

        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':customer_id', $customer_id);

        if ($get_stmt->execute()) {
            $get_success = $get_stmt->fetch(PDO::FETCH_ASSOC);

            if ($get_success) {
                $email = $get_success['email'];
                return $email;
            }
        }
        return '';
    } catch (Exception $e) {
        $pdo->rollback();
        throw new Exception('Get customer name query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Gets the venue price by name.
 *
 * @param object $pdo A PDO object that represents a connection to the database.
 * @param string $venue_name The name of the venue.
 *
 * @return float The venue price in dollars, or 0 if the venue does not exist.
 */
function getVenuePriceByName(object $pdo, string $venue_name): string {
    // Prepare the SQL statement.
    $sql = 'SELECT price FROM venues WHERE venue_name = :venue_name';

    // Bind the venue name to the SQL statement.
    $pdoStatement = $pdo->prepare($sql);
    $pdoStatement->bindParam(':venue_name', $venue_name);

    // Execute the SQL statement.
    $pdoStatement->execute();

    // Get the venue row from the PDOStatement object.
    $venueRow = $pdoStatement->fetch();

    // If the venue row is not empty, return the venue price.
    if ($venueRow) {
        return $venueRow['price'];
    }

    // Otherwise, return 0.
    return 0.0;
}

/**
 * Calculates the venue rental fee.
 *
 * @param int $eventStartedTime The event start time in seconds.
 * @param int $eventEndedTime The event end time in seconds.
 * @param float $venuePrice The venue price per hour.
 *
 * @return float The venue rental fee in dollars.
 */
function calculateVenueRentalFee(int $eventStartedTime, int $eventEndedTime, float $venuePrice): float {
    // Calculate the number of hours between the event start time and end time.
    $numberOfHours = ($eventEndedTime - $eventStartedTime) / 3600; // 3600 seconds in an hour

    // Calculate the venue rental fee.
    $venueRentalFee = $numberOfHours * $venuePrice;

    // Round the venue rental fee to 2 decimal places.
    $roundedVenueRentalFee = round($venueRentalFee, 2);

    // Return the rounded venue rental fee.
    return $roundedVenueRentalFee;
}

function calculateVenueRentalDuration(int $eventStartedTime, int $eventEndedTime): int
{
  // Calculate the number of hours between the event start time and end time.
  $numberOfHours = ($eventEndedTime - $eventStartedTime) / 3600; // 3600 seconds in an hour

  // Convert the number of hours to an integer.
  $numberOfHours = intval($numberOfHours);

  // Return the number of hours.
  return $numberOfHours;
}
