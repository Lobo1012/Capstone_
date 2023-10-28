<?php

declare(strict_types=1);

/**
 * Validate all admin register inputs.
 *
 * @param object $pdo The database connection.
 * @param string $username The username input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * @param string $password The password input.
 * 
 * @return string An error messages for each input.
 */
function adminRegisterValidator(
    object $pdo,
    string $username,
    string $email, 
    string $phone, 
    string $password
): string {
    if ($error = validateregisterInputs($username, $email, $phone, $password)) {
        return $error;
    } elseif ($error = validateregisterUsername($username)) {
        return $error;
    } elseif ($error = validateregisterEmail($pdo, $email)) {
        return $error;
    } elseif ($error = validateregisterPhone($pdo, $phone)) {
        return $error;
    } elseif ($error = validateregisterPassword($password)) {
        return $error;
    }
    return '';
}

/**
 * Validate input fields.
 * 
 * @param string $username The username input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * @param string $password The password input.
 *
 * @return string An error message if there is an empty inputs, else return an empty string.
 */
function validateRegisterInputs(
    string $username,
    string $email,
    string $phone,
    string $password
): string {
    if (
        empty($username) || 
        empty($email) || 
        empty($phone) || 
        empty($password)
    ) {
        return 'All fields are required.';
    }
    return '';
}

function validateRegisterUsername(string $username): string {
    if (strlen($username) < 2) {
        return 'Username is too short.';
    } elseif (strlen($username) > 50) {
        return 'Username is too long.';
    }
    return '';
}

/**
 * Validate the email address input.
 * 
 * @param object $pdo The database connection.
 * @param string $email The email input.
 *
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateRegisterEmail(object $pdo, string $email): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email.';
    } elseif (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM admin WHERE email = :email;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Email is already exist.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Email validate query failed. Error: ' . $e->getMessage());
        }
    }
}

/**
 * Validate the phone input.
 *
 * @param object $pdo The database connection.
 * @param string $phone The phone input.
 * 
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateRegisterPhone(object $pdo, string $phone): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM admin WHERE phone = :phone;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Phone is already exist.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Phone validate query failed. Error: ' . $e->getMessage());
        }
    }
}

/**
 * Validate the password input.
 * 
 * @param string $password The password input.
 *
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateRegisterPassword(string $password): string {
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters long.';
    } elseif (strlen($password) > 255) {
        return 'Password is too long.';
    } elseif (!preg_match('@[A-Z]@', $password)) {
        return 'Password must contain an uppercase letter.';
    } elseif (!preg_match('@[a-z]@', $password)) {
        return 'Password must contain a lowercase letter.';
    } elseif (!preg_match('@[^\w]@', $password)) {
        return 'Password must contain a symbol.';
    } elseif (!preg_match('@[0-9]@', $password)) {
        return 'Password must contain a number.';
    }
    return '';
}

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
        $stmt = $pdo->prepare('SELECT * FROM admin WHERE username = :username;');
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            return 'Username is not found.';
        }
        return '';
    } catch (Exception $e) {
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
        $query = 'SELECT password FROM admin WHERE username = :username;';
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $hashed_password = (string) $stmt->fetchColumn();

        if (!password_verify($password, $hashed_password)) {
            return 'Incorrect password.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Password validate query failed. Error: ' . $e->getMessage());
    }
}