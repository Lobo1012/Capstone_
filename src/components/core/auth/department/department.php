<?php

declare(strict_types=1);

/**
 * Register the department user.
 *
 * @param object $pdo The database connection.
 * @param string $first_name The first name input.
 * @param string $last_name The last name input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * @param string $password The password input.
 * 
 * @return bool Return true if register successful, else return false.
 * @throws Exception If there was an error querying the database.
 */
function departmentRegister(
    object $pdo, 
    string $first_name,
    string $last_name,
    string $email, 
    string $phone, 
    string $dept_name,
    string $password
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
        throw new Exception('Register query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Login in the department user.
 *
 * @param object $pdo The database connection.
 * @param string $email The email input.
 * @param string $password The password input.
 * 
 * @return bool Return true if login successful, else return false.
 * @throws Exception If there was an error querying the database.
 */
function departmentLogin(object $pdo, string $email, string $password): bool {
    try {
        $fetch_query = 'SELECT * FROM department_users WHERE email = :email;';
        
        $stmt = $pdo->prepare($fetch_query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $department = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($department && password_verify($password, $department['password'])) {
            session_regenerate_id();
            $_SESSION['department_id'] = $department['department_id'];
            $_SESSION['department_role'] = $department['role'];
            $_SESSION['department_name'] = $department['first_name'] . ' ' . $department['last_name'];

            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Sign in query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Logout the department user.
 *
 * This method logs out the department by clearing all session variables,
 * destroying the session cookie and session itself.
 */
function departmentLogout(): void {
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