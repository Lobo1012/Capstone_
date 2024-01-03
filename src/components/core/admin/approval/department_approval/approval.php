<?php

declare(strict_types=1);

// Serialize an array of selected equipments into a comma-separated string.
function serializeSelectedEquipments(array $selected_equipments): string {
    $serialized_equipments = implode(',', $selected_equipments);
    return $serialized_equipments;
}

// Create department request.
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
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $department_request_time = $date_time->format('Y-m-d H:i:s');

    try {
        $pdo->beginTransaction();

        $insert_query = <<<'SQL'
            INSERT INTO department_requests (
                department_id,
                event_name,
                organization,
                description,
                event_type,
                venue_name,
                event_started,
                event_ended,
                equipments,
                time_requested
            )
            VALUES (
                :department_id,
                :event_name,
                :organization,
                :description,
                :event_type,
                :venue_name,
                :event_started,
                :event_ended,
                :equipments,
                :time_requested
            );
        SQL;

        $update_query = <<<'SQL'
            UPDATE department_users
            SET last_request = :last_request
            WHERE department_id = :department_id;
        SQL;
        
        $insert_stmt = $pdo->prepare($insert_query);
        $insert_stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $insert_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $insert_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $insert_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
        $insert_stmt->bindParam(':equipments', $serializedEquipments, PDO::PARAM_STR);
        $insert_stmt->bindParam(':time_requested', $department_request_time, PDO::PARAM_STR);
        $insert_success = $insert_stmt->execute();

        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->bindParam(':last_request', $department_request_time, PDO::PARAM_STR);
        $update_stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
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

// Get department pending requests.
function getDepartmentPendingRequests(object $pdo): array {
    $status = 'pending';

    try {
        $get_query = 'SELECT * FROM department_requests WHERE status = :status;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $success = $stmt->execute();

        if ($success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department pending requests failed. Error: ' . $e->getMessage());
    }
}

// Retrieve approved department requests from the database.
function getDepartmentApprovedRequests(object $pdo): array {
    $status = 'approved';

    try {
        $get_query = 'SELECT * FROM department_requests WHERE status = :status;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $success = $stmt->execute();

        if ($success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department approved requests failed. Error: ' . $e->getMessage());
    }
}

// Gets all department rejected requests.
function getDepartmentRejectedRequests(object $pdo): array {
    $status = 'rejected';

    try {
        $get_query = 'SELECT * FROM department_requests WHERE status = :status;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $success = $stmt->execute();

        if ($success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department rejected requests failed. Error: ' . $e->getMessage());
    }
}

// Get department pending requests.
function getDepartmentRequests(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM department_requests;';

        $stmt = $pdo->prepare($get_query);
        $success = $stmt->execute();

        if ($success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department requests failed. Error: ' . $e->getMessage());
    }
}

// Approve department request.
function approveDepartmentRequest(object $pdo, int $approve_id, string $approver, string $approval_token): bool {
    $new_status = 'approved';
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $time_approved = $date_time->format('Y-m-d H:i:s');
    
    try {    
        $update_query = <<<'SQL'
            UPDATE department_requests
            SET status = :new_status, time_approved = :time_approved, approve_token = :approval_token, approver = :approver
            WHERE request_id = :approve_id;
        SQL;
    
        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->bindParam(':approve_id', $approve_id, PDO::PARAM_INT);
        $update_stmt->bindParam(':new_status', $new_status, PDO::PARAM_STR);
        $update_stmt->bindParam(':time_approved', $time_approved, PDO::PARAM_STR);
        $update_stmt->bindParam(':approval_token', $approval_token, PDO::PARAM_STR);
        $update_stmt->bindParam(':approver', $approver, PDO::PARAM_STR);
        $update_success = $update_stmt->execute();
    
        if ($update_success) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Approving request failed. Error: ' . $e->getMessage());
    }
}

// Dissapprove department request.
function rejectDepartmentRequest(object $pdo, int $reject_id, string $approver): bool {
    $new_status = 'rejected';
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $time_rejected = $date_time->format('Y-m-d H:i:s');

    try {    
        $update_query = <<<'SQL'
            UPDATE department_requests
            SET status = :new_status, time_rejected = :time_rejected, approver = :approver
            WHERE request_id = :reject_id;
        SQL;
    
        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':reject_id', $reject_id, PDO::PARAM_INT);
        $stmt->bindParam(':new_status', $new_status, PDO::PARAM_STR);
        $stmt->bindParam(':time_rejected', $time_rejected, PDO::PARAM_STR);
        $stmt->bindParam(':approver', $approver, PDO::PARAM_STR);
        $success = $stmt->execute();
    
        if ($success) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Rejecting request failed. Error: ' . $e->getMessage());
    }
}
    

// Get department request by Id.
function getDepartmentRequestById(object $pdo): array {
    $department_id = $_SESSION['department_id'];
    
    try {
        $get_query = 'SELECT * FROM department_requests WHERE department_id = :department_id;';
    
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $success = $stmt->execute();

        if ($success) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get department request failed. Error: ' . $e->getMessage());
    }
}

// Get approver name.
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


// Get approver name.
function getDepartmentName(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM department_users WHERE department_id = :department_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':department_id', $department_id);

        if ($stmt->execute()) {
            $department = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($department) {
                return $department['first_name'] . ' ' . $department['last_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get department name failed. Error: ' . $e->getMessage());
    }
}

function getDepartmentType(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT department_name FROM department_users WHERE department_id = :department_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':department_id', $department_id);

        if ($stmt->execute()) {
            $department = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($department) {
                return $department['department_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get department name failed. Error: ' . $e->getMessage());
    }
}

// Gets the email address of the department with the given ID.
function getDepartmentEmail(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT email FROM department_users WHERE department_id = :department_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':department_id', $department_id);

        if ($stmt->execute()) {
            $department = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($department) {
                return $department['email'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get department name failed. Error: ' . $e->getMessage());
    }
}

// Fetch admin row from the database.
function getDepartmentApprovalRow(object $pdo, int $id): string {
    try {
        $get_query = <<<'SQL'
            SELECT department_requests.*, department_users.department_id, department_users.first_name, department_users.last_name
            FROM department_requests
            INNER JOIN department_users
            ON department_requests.department_id = department_users.department_id
            WHERE request_id = :request_id
        SQL;
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':request_id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch department request row data failed. Error: ' . $e->getMessage());
    }
}

// Function to insert customer notification into the database
function insertNotification($pdo, $department_id, $notification_type, $notification_message) {

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $created_at = $date_time->format('Y-m-d H:i:s');

    $sql = "INSERT INTO notifications (department_id, notification_type, notification_message, created_at) VALUES (:department_id, :notification_type, :notification_message, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':department_id', $department_id);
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

// Fetch department request venue name.
function getDepartmentVenueName(object $pdo, int $approve_id): string {
    try {
        $get_query = <<<'SQL'
            SELECT venue_name
            FROM department_requests
            WHERE request_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $approve_id);

        if ($stmt->execute()) {
            $department = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($department) {
                return $department['venue_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get department venue name failed. Error: ' . $e->getMessage());
    }
}

// Fetch department request event started.
function getDepartmentEventStarted(object $pdo, int $approve_id): string {
    try {
        $get_query = <<<'SQL'
            SELECT event_started
            FROM department_requests
            WHERE request_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $approve_id);

        if ($stmt->execute()) {
            $department = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($department) {
                return $department['event_started'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get department event started failed. Error: ' . $e->getMessage());
    }
}

// Fetch department request event ended.
function getDepartmentEventEnded(object $pdo, int $approve_id): string {
    try {
        $get_query = <<<'SQL'
            SELECT event_ended
            FROM department_requests
            WHERE request_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $approve_id);

        if ($stmt->execute()) {
            $department = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($department) {
                return $department['event_ended'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get department event ended failed. Error: ' . $e->getMessage());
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