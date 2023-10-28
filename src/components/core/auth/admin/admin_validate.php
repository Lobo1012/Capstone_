<?php

declare(strict_types=1);

/**
 * login validator.
 * 
 * @param object $pdo The database connection.
 * @param string $username The username input.
 * @param string $password The password input.
 *
 * @return string An error message if there is an empty inputs, else return an empty string.
 */
function adminLoginValidator(object $pdo, string $username, string $password): string {
    if ($input_error = validateLoginInputs($username, $password)) {
        return $input_error;
    } elseif ($username_error = validateLoginUsername($pdo, $username)) {
        return $username_error;
    } elseif ($password_error = validateLoginPassword($pdo, $username, $password)) {
        return $password_error;
    }
    return '';
}

/**
 * Validate input fields.
 * 
 * @param string $username The username input.
 * @param string $password The password input.
 *
 * @return string An error message if there is an empty inputs, else return an empty string.
 */
function validateLoginInputs(string $username, string $password): string {
    if (empty($username) || empty($password)) {
        return 'All fields are required.';
    }
    return '';
}

/**
 * Validate the username if it is not registered in the database.
 *
 * @param object $pdo The database connection.
 * @param string $username The username input.
 * 
 * @return string An error message if the username is not registered, else return an empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateLoginUsername(object $pdo, string $username): string {
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('SELECT * FROM admin WHERE username = :username;');
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            $pdo->commit();
            return 'Username not found.';
        }
        return '';
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Username validate query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Check if the provided password matches the hashed password in the database.
 *
 * @param object $pdo The database connection.
 * @param string $username The username input.
 * @param string $password The password input.
 * 
 * @return string An error message if the password doesn't match, else return an empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateLoginPassword(object $pdo, string $username, string $password): string {
    try {
        $pdo->beginTransaction();

        $query = 'SELECT password FROM admin WHERE username = :username;';
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $hashed_password = (string) $stmt->fetchColumn();

        if (!password_verify($password, $hashed_password)) {
            $pdo->commit();
            return 'Incorrect password.';
        }
        return '';
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Password validate query failed. Error: ' . $e->getMessage());
    }
}