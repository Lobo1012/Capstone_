<?php

declare(strict_types=1);

// Serialize an array of selected equipments into a comma-separated string.
function serializeSelectedEquipments(array $selected_equipments): string {
    $serialized_equipments = implode(',', $selected_equipments);
    return $serialized_equipments;
}

// Create customer request.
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
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $customer_request_time = $date_time->format('Y-m-d H:i:s');

    try {
        $pdo->beginTransaction();

        $insert_query = <<<'SQL'
            INSERT INTO customer_requests (
                customer_id,
                event_name,
                organization, 
                description,
                event_type,
                venue_name,
                event_started,
                event_ended,
                event_duration,
                venueTotal_fee,
                equipments,
                totalEquipmentFee,
                totalPaymentFee,
                time_requested
            )
            VALUES (
                :customer_id,
                :event_name,
                :organization,
                :description,
                :event_type,
                :venue_name,
                :event_started,
                :event_ended,
                :event_duration,
                :venueRentalFee,
                :equipments,
                :totalEquipmentFee,
                :totalPaymentFee,
                :customer_request_time
            );
        SQL;

        $update_query = <<<'SQL'
            UPDATE customers
            SET last_request = :last_request
            WHERE customer_id = :customer_id;
        SQL;
    
        $insert_stmt = $pdo->prepare($insert_query);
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
        $insert_stmt->bindParam(':totalPaymentFee', $totalPayment, PDO::PARAM_INT);
        $insert_stmt->bindParam(':customer_request_time', $customer_request_time, PDO::PARAM_STR);
        $insert_success = $insert_stmt->execute();

        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->bindParam(':last_request', $customer_request_time, PDO::PARAM_STR);
        $update_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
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

// Get customer pending requests.
function getCustomerPendingRequests(object $pdo): array {
    $status = 'pending';

    try {
        $get_query = 'SELECT * FROM customer_requests WHERE status = :status;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $stmt->execute();

        if ($get_success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer pending requests failed. Error: ' . $e->getMessage());
    }
}

// Get customer approved requests.
function getCustomerApprovedRequests(object $pdo): array {
    $status = 'approved';

    try {
        $get_query = 'SELECT * FROM customer_requests WHERE status = :status;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $stmt->execute();

        if ($get_success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer approved requests failed. Error: ' . $e->getMessage());
    }
}

// Get customer rejected requests.
function getCustomerRejectedRequests(object $pdo): array {
    $status = 'rejected';

    try {
        $get_query = 'SELECT * FROM customer_requests WHERE status = :status;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $stmt->execute();

        if ($get_success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer rejected requests failed. Error: ' . $e->getMessage());
    }
}

// Get customer pending requests.
function getCustomerRequests(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM customer_requests;';

        $stmt = $pdo->prepare($get_query);
        $success = $stmt->execute();

        if ($success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer requests failed. Error: ' . $e->getMessage());
    }
}

// Approve customer request.
function approveCustomerRequest(object $pdo, int $approve_id, string $approver, string $approval_token): bool {
    $new_status = 'approved';
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $time_approved = $date_time->format('Y-m-d H:i:s');
    
    try {    
        $update_query = <<<'SQL'
            UPDATE customer_requests
            SET status = :new_status, time_approved = :time_approved, approve_token = :approval_token, approver = :approver
            WHERE request_id = :approve_id;
        SQL;
    
        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':approve_id', $approve_id, PDO::PARAM_INT);
        $stmt->bindParam(':new_status', $new_status, PDO::PARAM_STR);
        $stmt->bindParam(':time_approved', $time_approved, PDO::PARAM_STR);
        $stmt->bindParam(':approval_token', $approval_token, PDO::PARAM_STR);
        $stmt->bindParam(':approver', $approver, PDO::PARAM_STR);
        $update_success = $stmt->execute();
    
        if ($update_success) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Approving customer request failed. Error: ' . $e->getMessage());
    }
}
    
// Dissapprove customer request.
function rejectCustomerRequest(object $pdo, int $reject_id, string $approver, int $customer_id): bool {
    try {
        $pdo->beginTransaction();

        $last_request = NULL;
        $new_status = 'rejected';
        date_default_timezone_set('Asia/Manila');
        $date_time = new DateTime();
        $time_rejected = $date_time->format('Y-m-d H:i:s');

        $update_query = <<<'SQL'
            UPDATE customer_requests
            SET status = :new_status, time_rejected = :time_rejected, approver = :approver
            WHERE request_id = :reject_id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':reject_id', $reject_id, PDO::PARAM_INT);
        $stmt->bindParam(':new_status', $new_status, PDO::PARAM_STR);
        $stmt->bindParam(':time_rejected', $time_rejected, PDO::PARAM_STR);
        $stmt->bindParam(':approver', $approver, PDO::PARAM_STR);
        $stmt->execute();

        $update_last_request = <<<'SQL'
            UPDATE customers
            SET last_request = :last_request
            WHERE customer_id = :customer_id;
        SQL;

        $update_stmt = $pdo->prepare($update_last_request);
        $update_stmt->bindParam(':last_request', $last_request, PDO::PARAM_STR);
        $update_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $update_stmt->execute();

        $pdo->commit();

        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Rejecting customer request failed. Error: ' . $e->getMessage());
    }
}


// Get customer request by Id.
function getCustomerRequestById(object $pdo): array {
    $customer_id = $_SESSION['customer_id'];
    
    try {
        $get_query = 'SELECT * FROM customer_requests WHERE customer_id = :customer_id;';
    
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $get_success = $stmt->execute();

        if ($get_success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer request failed. Error: ' . $e->getMessage());
    }
}

// Get approver full name.
function getApproverName(object $pdo, int $approver_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM approvers WHERE approver_id = :approver_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':approver_id', $approver_id);

        if ($stmt->execute()) {
            $approver = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($approver) {
                return $approver['first_name'] . ' ' . $approver['last_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get approver name failed. Error: ' . $e->getMessage());
    }
}

// Get customer full name.
function getCustomerName(object $pdo, int $customer_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM customers WHERE customer_id = :customer_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':customer_id', $customer_id);

        if ($stmt->execute()) {
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($customer) {
                return $customer['first_name'] . ' ' . $customer['last_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get customer name failed. Error: ' . $e->getMessage());
    }
}

// Gets customer email.
function getCustomerEmail(object $pdo, int $customer_id): string {
    try {
        $get_query = 'SELECT email FROM customers WHERE customer_id = :customer_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':customer_id', $customer_id);

        if ($stmt->execute()) {
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($customer) {
                return $customer['email'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get customer email failed. Error: ' . $e->getMessage());
    }
}

// Gets the venue price by name.
function getVenuePriceByName(object $pdo, string $venue_name): string {
    $get_query = 'SELECT price FROM venues WHERE venue_name = :venue_name;';

    $stmt = $pdo->prepare($get_query);
    $stmt->bindParam(':venue_name', $venue_name);
    $stmt->execute();
    $venue_row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($venue_row) {
        return $venue_row['price'];
    }
    return 0.0;
}

// Calculates the venue rental fee.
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

function calculateVenueRentalDuration($eventStartedTime, $eventEndedTime) {
    // Calculate the duration in seconds
    $durationInSeconds = $eventEndedTime - $eventStartedTime;

    // Convert seconds to hours
    $durationInHours = $durationInSeconds / 3600;

    // Format the duration with 2 decimal places
    $formattedDuration = number_format($durationInHours, 2);

    return $formattedDuration;
}

// Fetch admin row from the database.
function getCustomerApprovalRow(object $pdo, int $id): string {
    try {
        $get_query = <<<'SQL'
            SELECT customer_requests.*, customers.customer_id, customers.first_name, customers.last_name
            FROM customer_requests
            INNER JOIN customers
            ON customer_requests.customer_id = customers.customer_id
            WHERE request_id = :id;
        SQL;
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch customer request row data failed. Error: ' . $e->getMessage());
    }
}

// Function to insert customer notification into the database
function insertNotification($pdo, $customer_id, $notification_type, $notification_message) {

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $created_at = $date_time->format('Y-m-d H:i:s');

    $sql = "INSERT INTO notifications (customer_id, notification_type, notification_message, created_at) VALUES (:customer_id, :notification_type, :notification_message, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->bindParam(':notification_type', $notification_type);
    $stmt->bindParam(':notification_message', $notification_message);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->execute();
}

// Function to insert approver notification into the database
function insertApproverNotification($pdo, $notification_type, $notification_message) {
    
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $created_at = $date_time->format('Y-m-d H:i:s');

    $sql = "INSERT INTO approver_notifications (notification_type, notification_message, created_at) VALUES (:notification_type, :notification_message, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':notification_type', $notification_type);
    $stmt->bindParam(':notification_message', $notification_message);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->execute();
};

// Function to insert admin notification into the database
function insertAdminNotification($pdo, $notif_type, $notif_message) {
        
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $created_at = $date_time->format('Y-m-d H:i:s');

    $sql = "INSERT INTO admin_notifications (notification_type, notification_message, created_at) VALUES (:notif_type, :notif_message, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':notif_type', $notif_type);
    $stmt->bindParam(':notif_message', $notif_message);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->execute();
}

// Function to insert cashier notification into the database
function insertCashierNotification($pdo, $notification_type, $notification_message) {
    
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $created_at = $date_time->format('Y-m-d H:i:s');

    $sql = "INSERT INTO cashier_notifications (notification_type, notification_message, created_at) VALUES (:notification_type, :notification_message, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':notification_type', $notification_type);
    $stmt->bindParam(':notification_message', $notification_message);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->execute();
};

// Fetch customer request venue name.
function getCustomerVenueName(object $pdo, int $approve_id): string {
    try {
        $get_query = <<<'SQL'
            SELECT venue_name
            FROM customer_requests
            WHERE request_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $approve_id);

        if ($stmt->execute()) {
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($customer) {
                return $customer['venue_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get customer venue name failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer request event started.
function getCustomerEventStarted(object $pdo, int $approve_id): string {
    try {
        $get_query = <<<'SQL'
            SELECT event_started
            FROM customer_requests
            WHERE request_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $approve_id);

        if ($stmt->execute()) {
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($customer) {
                return $customer['event_started'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get customer event started failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer request event ended.
function getCustomerEventEnded(object $pdo, int $approve_id): string {
    try {
        $get_query = <<<'SQL'
            SELECT event_ended
            FROM customer_requests
            WHERE request_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $approve_id);

        if ($stmt->execute()) {
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($customer) {
                return $customer['event_ended'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get customer event ended failed. Error: ' . $e->getMessage());
    }
}

// Function to reject conflicting department and customer request.
function rejectConflictingRequests(object $pdo, string $venue_name, string $event_started, string $event_ended, int $approve_id): bool {
    try {
        // Get the starting datetime and venue of the approved request for department
        $department_query = <<<'SQL'
            SELECT event_started, event_ended, venue_name
            FROM department_requests
            WHERE request_id = :request_id
            AND status = 'approved';
        SQL;

        $department_stmt = $pdo->prepare($department_query);
        $department_stmt->bindParam(':request_id', $approve_id, PDO::PARAM_INT);
        $department_stmt->execute();
        $department_result = $department_stmt->fetch(PDO::FETCH_ASSOC);
        $department_stmt->closeCursor();

        // Get the starting datetime and venue of the approved request for customer
        $customer_query = <<<'SQL'
            SELECT event_started, event_ended, venue_name
            FROM customer_requests
            WHERE request_id = :request_id
            AND status = 'approved';
        SQL;

        $customer_stmt = $pdo->prepare($customer_query);
        $customer_stmt->bindParam(':request_id', $approve_id, PDO::PARAM_INT);
        $customer_stmt->execute();
        $customer_result = $customer_stmt->fetch(PDO::FETCH_ASSOC);
        $customer_stmt->closeCursor();

        if ($department_result || $customer_result) {
            // Reject requests with the same venue and datetime conflict for department
            $department_update_query = <<<'SQL'
                UPDATE department_requests
                SET status = 'rejected', time_rejected = CURRENT_TIMESTAMP
                WHERE status = 'pending'
                AND venue_name = :venue_name
                AND event_started <= :event_ended
                AND event_ended >= :event_started
                AND request_id != :request_id;
            SQL;

            $department_update_stmt = $pdo->prepare($department_update_query);
            $department_update_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
            $department_update_stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
            $department_update_stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
            $department_update_stmt->bindParam(':request_id', $approve_id, PDO::PARAM_INT);
            $department_update_stmt->execute();
            $department_update_stmt->closeCursor();

            // Reject requests with the same venue and datetime conflict for customer
            $customer_update_query = <<<'SQL'
                UPDATE customer_requests
                SET status = 'rejected', time_rejected = CURRENT_TIMESTAMP
                WHERE status = 'pending'
                AND venue_name = :venue_name
                AND event_started <= :event_ended
                AND event_ended >= :event_started
                AND request_id != :request_id;
            SQL;

            $customer_update_stmt = $pdo->prepare($customer_update_query);
            $customer_update_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
            $customer_update_stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
            $customer_update_stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
            $customer_update_stmt->bindParam(':request_id', $approve_id, PDO::PARAM_INT);
            $customer_update_stmt->execute();
            $customer_update_stmt->closeCursor();

            return true;
        }

        return false;
    } catch (Exception $e) {
        throw new Exception('Update status to reject failed. Error: ' . $e->getMessage());
    }
}