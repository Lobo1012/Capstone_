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
    string $password
): bool {
    try {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        $signup_query = <<<'SQL'
            INSERT INTO customers (first_name, last_name, email, phone, address, password)
            VALUES (:first_name, :last_name, :email, :phone, :address, :password);
        SQL;

        $stmt = $pdo->prepare($signup_query);
        $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':address', $address, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Register query failed. Error: ' . $e->getMessage());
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