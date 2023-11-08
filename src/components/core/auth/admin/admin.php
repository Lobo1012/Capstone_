<?php

declare(strict_types=1);

// Admin register.
function adminRegister(
    object $pdo, 
    string $username,
    string $email,
    string $phone,
    string $password
): bool {
    try {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        $insert_query = <<<'SQL'
            INSERT INTO admin (username, email, phone, password)
            VALUES (:username, :email, :phone, :password);
        SQL;

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Validate admin register failed. Error: ' . $e->getMessage());
    }
}

// Admin login.
function adminLogin(object $pdo, string $username, string $password): bool {
    try {
        $get_query = 'SELECT * FROM admin WHERE username = :username;';

        $stmt = $pdo->prepare($get_query);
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
        throw new Exception('Validate admin login failed. Error: ' . $e->getMessage());
    }
}

// Admin logout.
function adminLogout(): void {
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