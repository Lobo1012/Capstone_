<?php

declare(strict_types=1);

/**
 * Register the customer.
 *
 * @param object $pdo The database connection.
 * @param string $first_name The first name input.
 * @param string $last_name The last name input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * @param string $address The address input.
 * @param string $password The password input.
 * 
 * @return bool Return true if register successful, else return false.
 * @throws Exception If there was an error querying the database.
 */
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
        throw new Exception('Register query failed. Error: ' . $e->getMessage());
    }
}

function customerVerify(
    object $pdo,
    int $customer_id
): bool {
    try {
       
        $verify_query = <<<'SQL'
            UPDATE customers SET is_verified = 1  WHERE customer_id = :customer_id;
        SQL;

        $stmt = $pdo->prepare($verify_query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Verify query failed. Error: ' . $e->getMessage());
    }
}

function deleteOTP($pdo, int $customer_id) {
    try {
        $delete_query = 'UPDATE customers SET otp = NULL WHERE customer_id = :customer_id';

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
        return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete Approve Token Query Failed. Error: ' . $e->getMessage());
    }
}

function getAllCustomerIDByOTP(object $pdo, string $entered_otp): int {
    try {
        $customer_id = null;
    
        // Get all customer requests with the given approve token
        $getQuery = 'SELECT customer_id FROM customers WHERE otp = :entered_otp';
    
        $getStmt = $pdo->prepare($getQuery);
        $getStmt->bindParam(':entered_otp', $entered_otp);
    
        if ($getStmt->execute()) {
            $getSuccess = $getStmt->fetch(PDO::FETCH_ASSOC);
    
            if ($getSuccess) {
            $customer_id = $getSuccess['customer_id'];
            }
        }
    
        return $customer_id;
        } catch (Exception $e) {
        $pdo->rollback();
        throw new Exception('Get all customer requests by approve token query failed. Error: ' . $e->getMessage());
        }
}


/**
 * Login in the customer.
 *
 * @param object $pdo The database connection.
 * @param string $email The email input.
 * @param string $password The password input.
 * 
 * @return bool Return true if login successful, else return false.
 * @throws Exception If there was an error querying the database.
 */
function customerLogin(object $pdo, string $email, string $password): bool {
    try {
        $fetch_query = 'SELECT * FROM customers WHERE email = :email;';

        $stmt = $pdo->prepare($fetch_query);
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
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Sign in query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Generate a 6-digit OTP.
 *
 * This function generates a random 6-digit OTP (One-Time Password)
 * within the range of 100000 to 999999.
 *
 * @return int The generated OTP.
 */
function generateOTP(): int {
    $otp = (int)rand(100000, 999999);
    return $otp;
}

/**
 * Logout the customer.
 *
 * This method logs out the user by clearing all session variables,
 * destroying the session cookie and session itself.
 */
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