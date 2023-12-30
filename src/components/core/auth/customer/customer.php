<?php

declare(strict_types=1);

// Customer register.
function customerRegister(
    object $pdo, 
    string $first_name,
    string $last_name,
    string $email, 
    string $phone, 
    string $address, 
    string $password,
    int $otp
): bool {
    try {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        $signup_query = <<<'SQL'
            INSERT INTO customers (first_name, last_name, email, phone, address, password, otp)
            VALUES (:first_name, :last_name, :email, :phone, :address, :password, :otp);
        SQL;

        $stmt = $pdo->prepare($signup_query);
        $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':address', $address, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':otp', $otp, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Validate customer register failed. Error: ' . $e->getMessage());
    }
}

function resendOTP(
    object $pdo, 
    string $email, 
    int $otp
): bool {
    try {
        
        $resend_query = 'UPDATE customers SET otp = :otp  WHERE email = :email;';

        $stmt = $pdo->prepare($resend_query);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':otp', $otp, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Resend OTP failed. Error: ' . $e->getMessage());
    }
}

// Customer login.
function customerLogin(object $pdo, string $email, string $password): bool {
    try {
        $get_query = 'SELECT * FROM customers WHERE email = :email;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($customer && password_verify($password, $customer['password'])) {
            session_regenerate_id();
            $_SESSION['customer_name'] = $customer['first_name'] . ' ' . $customer['last_name'];
            $_SESSION['customer_id'] = $customer['customer_id'];
            $_SESSION['customer_fname'] = $customer['first_name'];
            $_SESSION['customer_lname'] = $customer['last_name'];
            $_SESSION['customer_email'] = $customer['email'];
            $_SESSION['customer_contact'] = $customer['phone'];
            $_SESSION['customer_address'] = $customer['address'];
            $_SESSION['customer_password'] = $customer['password'];
            $_SESSION['customer_role'] = $customer['role'];
            $_SESSION['last_regeneration'] = time();
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Validate customer login failed. Error: ' . $e->getMessage());
    }
}

// Customer logout.
function customerLogout(): void {
    // Clear all session variables
    $_SESSION = [];

    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 3600, // Set the expiration time to a moment in the past
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();
}

// Customer Verify.
function customerVerify(object $pdo, int $customer_id): bool {
    try {
        $update_query = 'UPDATE customers SET is_verified = 1  WHERE customer_id = :customer_id;';

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Validate customer verify failed. Error: ' . $e->getMessage());
    }
}

// Customer delete OTP.
function deleteOTP($pdo, int $customer_id) {
    try {
        $update_query = 'UPDATE customers SET otp = NULL WHERE customer_id = :customer_id';

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Validate customer delete OTP Failed. Error: ' . $e->getMessage());
    }
}

// Customers OTP.
function getAllCustomerIDByOTP(object $pdo, string $entered_otp): int {
    try {
        $get_query = 'SELECT customer_id FROM customers WHERE otp = :entered_otp';

        $getStmt = $pdo->prepare($get_query);
        $getStmt->bindParam(':entered_otp', $entered_otp);
    
        if ($getStmt->execute()) {
            $getSuccess = $getStmt->fetch(PDO::FETCH_ASSOC);
    
            if ($getSuccess) {
                return $getSuccess['customer_id'];
            }
        }
        return null;
    } catch (Exception $e) {
        throw new Exception('Validate get customers OTP. Error: ' . $e->getMessage());
    }
}

// Get customer by email.
function getCustomerByEmail(object $pdo, string $email): array {
    try {
        $get_query = 'SELECT * FROM customers WHERE email = :email';
        
        $getStmt = $pdo->prepare($get_query);
        $getStmt->bindParam(':email', $email);
        $getStmt->execute();
        $customerData = $getStmt->fetch(PDO::FETCH_ASSOC);

        if ($customerData) {
            return $customerData; // Return the customer's email as a string
        } else {
            return []; // Return an empty array if no customer is found
        }
    } catch (Exception $e) {
        throw new Exception('Validate get customers OTP. Error: ' . $e->getMessage());
    }
}

// Generate a 6-digit OTP.
function generateOTP(): int {
    $otp = (int)rand(100000, 999999);
    return $otp;
}

// Customer reset password.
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