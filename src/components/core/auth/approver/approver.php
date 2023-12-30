<?php

declare(strict_types=1);

// Approver register.
function approverRegister(
    object $pdo, 
    string $first_name,
    string $last_name,
    string $email, 
    string $phone, 
    string $password
): bool {
    try {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        $insert_query = <<<'SQL'
            INSERT INTO approvers (first_name, last_name, email, phone, password)
            VALUES (:first_name, :last_name, :email, :phone, :password);
        SQL;

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Validate approver register failed. Error: ' . $e->getMessage());
    }
}

// Approver login.
function approverLogin(object $pdo, string $email, string $password): bool {
    try {        
        $stmt = $pdo->prepare('SELECT * FROM approvers WHERE email = :email;');
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $approver = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($approver && password_verify($password, $approver['password'])) {
            session_regenerate_id();
            $_SESSION['approver_id'] = $approver['approver_id'];
            $_SESSION['approver_name'] = $approver['first_name'] . ' ' . $approver['last_name'];
            $_SESSION['last_regeneration'] = time();
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Validate approver login failed. Error: ' . $e->getMessage());
    }
}

// Approver logout.
function approverLogout(): void {
    // Clear all session variables
    $_SESSION = [];

    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 3600,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();
}


// Get approver by email.
function getApproverByEmail(object $pdo, string $email): array {
    try {
        $get_query = 'SELECT * FROM approvers WHERE email = :email';

        $getStmt = $pdo->prepare($get_query);
        $getStmt->bindParam(':email', $email);
        $getStmt->execute();
        $approver_data = $getStmt->fetch(PDO::FETCH_ASSOC);

        if ($approver_data) {
            return $approver_data;
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Validate get approver OTP. Error: ' . $e->getMessage());
    }
}

// Generate a 6-digit OTP.
function generateOTP(): int {
    $otp = (int)rand(100000, 999999);
    return $otp;
}

// approver reset password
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