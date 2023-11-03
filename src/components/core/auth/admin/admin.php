<?php

declare(strict_types=1);

/**
 * Register the admin.
 *
 * @param object $pdo The database connection.
 * @param string $username The username input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * @param string $password The password input.
 * 
 * @return bool Return true if register successful, else return false.
 * @throws Exception If there was an error querying the database.
 */
function adminRegister(
    object $pdo, 
    string $username,
    string $email,
    string $phone,
    string $password
): bool {
    try {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        $signup_query = <<<'SQL'
            INSERT INTO admin (username, email, phone, password)
            VALUES (:username, :email, :phone, :password);
        SQL;

        $stmt = $pdo->prepare($signup_query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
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
 * Login the admin .
 *
 * @param object $pdo The database connection.
 * @param string $username The username input.
 * @param string $password The password input.
 * 
 * @return bool Return true if login successful, else return false.
 * @throws Exception If there was an error querying the database.
 */
function adminLogin(object $pdo, string $username, string $password): bool {
    try {
        $stmt = $pdo->prepare('SELECT * FROM admin WHERE username = :username;');
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id();
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_photo'] = $admin['photo'];
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Admin sign in query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Logout the admin.
 *
 * This method logs out the admin by clearing all session variables,
 * destroying the session cookie and session itself.
 */
function adminLogout(): void {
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