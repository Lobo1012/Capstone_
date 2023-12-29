<?php

declare(strict_types=1);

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

// Get admin full name.
function getAdminUsername(object $pdo, int $admin_id): string {
    try {
        $get_query = 'SELECT username FROM admin WHERE admin_id = :admin_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':admin_id', $admin_id);

        if ($stmt->execute()) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($admin) {
                return $admin['username'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get admin name failed. Error: ' . $e->getMessage());
    }
}

// Delete a department request.
function deleteDepartmentRequest(object $pdo, int $delete_id): bool {
    try {
    $delete_query = <<<'SQL'
        DELETE FROM department_requests
        WHERE request_id = :delete_id;
    SQL;

    $stmt = $pdo->prepare($delete_query);
    $stmt->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
    $delete_success = $stmt->execute();

    if ($delete_success) {
        return true;
    }
    return false;
    } catch (Exception $e) {
    throw new Exception('Deleting department request failed. Error: ' . $e->getMessage());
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