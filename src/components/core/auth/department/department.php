<?php

declare(strict_types=1);

// Department register.
function departmentRequestAccount(
    object $pdo, 
    string $first_name,
    string $last_name,
    string $email, 
    string $phone, 
    string $password,
    string $dept_name
): bool {
    try {
        $status = 'pending';

        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        $signup_query = <<<'SQL'
            INSERT INTO department_users (first_name, last_name, email, phone, password, department_name, status)
            VALUES (:first_name, :last_name, :email, :phone, :password, :department_name, :status);
        SQL;

        $stmt = $pdo->prepare($signup_query);
        $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':department_name', $dept_name, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Validate department request account failed. Error: ' . $e->getMessage());
    }
}

// Department register.
function departmentRegister(
    object $pdo, 
    string $first_name,
    string $last_name,
    string $email, 
    string $phone, 
    string $password,
    string $dept_name
): bool {
    try {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        $signup_query = <<<'SQL'
            INSERT INTO department_users (first_name, last_name, email, phone, password, department_name)
            VALUES (:first_name, :last_name, :email, :phone, :password, :department_name);
        SQL;

        $stmt = $pdo->prepare($signup_query);
        $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':department_name', $dept_name, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Validate department register failed. Error: ' . $e->getMessage());
    }
}

// Department login.
function departmentLogin(object $pdo, string $email, string $password): bool {
    try {        
        $get_query = 'SELECT * FROM department_users WHERE email = :email;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $department = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($department && password_verify($password, $department['password'])) {
            session_regenerate_id();
            $_SESSION['department_id'] = $department['department_id'];
            $_SESSION['department_role'] = $department['role'];
            $_SESSION['department_name'] = $department['first_name'] . ' ' . $department['last_name'];
            $_SESSION['last_regeneration'] = time();
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Validate department login failed. Error: ' . $e->getMessage());
    }
}

// Department logout.
function departmentLogout(): void {
    // Clear all session variables
    $_SESSION = [];

    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 3600, // 30 minutes
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();
}

// Get department by email.
function getDepartmentByEmail(object $pdo, string $email): array {
    try {
        $get_query = 'SELECT * FROM department_users WHERE email = :email';

        $getStmt = $pdo->prepare($get_query);
        $getStmt->bindParam(':email', $email);
        $getStmt->execute();
        $department_data = $getStmt->fetch(PDO::FETCH_ASSOC);

        if ($department_data) {
            return $department_data;
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Validate get department OTP. Error: ' . $e->getMessage());
    }
}

// Generate a 6-digit OTP.
function generateOTP(): int {
    $otp = (int)rand(100000, 999999);
    return $otp;
}

// Department reset password
function insertTempEmail(
    object $pdo, 
    string $email, 
    int $otp,
    string $expDate
): bool {
    try {
        $insert_query = <<<'SQL'
            INSERT INTO `password_reset_temp` (`email`, `otp`, `expDate`)
            VALUES (:email, :otp, :expDate);
        SQL;
        
        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':otp', $otp);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':expDate', $expDate);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Insert_password_reset_temp failed. Error: ' . $e->getMessage());
    }
}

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

function deleteTempEmail($pdo, $email)
{
    try {
        // Prepare the deletion query
        $delete_query = "DELETE FROM password_reset_temp WHERE email = :email";
        $stmt = $pdo->prepare($delete_query);

        // Bind the email parameter
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);

        // Execute the query
        $stmt->execute();

        // Return True on successful deletion
        return true;

    } catch (PDOException $e) {
        // Handle database errors
        error_log("Failed to delete temp email: " . $e->getMessage());
        return false;
    }
}