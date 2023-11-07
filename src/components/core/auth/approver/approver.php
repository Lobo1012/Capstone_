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