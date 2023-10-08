<?php

declare(strict_types=1);

/**
 * Validate all approver register inputs.
 *
 * @param object $pdo The database connection.
 * @param string $username The username input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * @param string $password The password input.
 * 
 * @return string An error messages for each input.
 */
function approverRegisterValidator(
    object $pdo,
    string $username,
    string $email, 
    string $phone, 
    string $password
): string {
    if ($inputs_error = validateregisterInputs($username, $email, $phone, $password)) {
        return $inputs_error;
    } elseif ($username_error = validateregisterUsername($pdo, $username)) {
        return $username_error;
    } elseif ($email_error = validateregisterEmail($pdo, $email)) {
        return $email_error;
    } elseif ($phone_error = validateregisterPhone($pdo, $phone)) {
        return $phone_error;
    } elseif ($password_error = validateregisterPassword($password)) {
        return $password_error;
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
        return 'Fill all input fields.';
    }
    return '';
}

/**
 * Validate the full name input.
 * 
 * @param string $first_name The first name input.
 * @param string $last_name The last name input.
 *
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateRegisterUsername(object $pdo, string $username): string {
    if (strlen($username) < 2) {
        return 'Username is too short.';
    } elseif (strlen($username) > 50) {
        return 'Username is too long.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT * FROM approver WHERE username = :username;');
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Username is already exist.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Username Validate Query Failed. Error: ' . $e->getMessage());
        }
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
    } else {
        try {
            $stmt = $pdo->prepare('SELECT * FROM approver WHERE email = :email;');
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Email is already exist.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Email Validate Query Failed. Error: ' . $e->getMessage());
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
            $stmt = $pdo->prepare('SELECT * FROM approver WHERE phone = :phone;');
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Phone is already exist.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Phone Validate Query Failed. Error: ' . $e->getMessage());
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
 * Validate all approver login inputs.
 *
 * @param object $pdo The database connection.
 * @param string $username The username input.
 * @param string $password The password input.
 * 
 * @return array An array of error messages for each input.
 */
function approverLoginValidator(object $pdo, string $username, string $password): string {
    if ($input_error = validateloginInputs($username, $password)) {
        return $input_error;
    } elseif ($username_error = validateloginUsername($pdo, $username)) {
        return $username_error;
    } elseif ($password_error = validateloginPassword($pdo, $username, $password)) {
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
        return 'Fill all input fields.';
    }
    return '';
}

/**
 * Validate the username if it is not registered in the database, check using email.
 *
 * @param object $pdo The database connection.
 * @param string $email The email input.
 * 
 * @return string An error message if the usename is not registered, else return an empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateLoginUsername(object $pdo, string $username): string {
    try {
        $stmt = $pdo->prepare('SELECT * FROM approver WHERE (username = :username);');
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            return 'Username is not registered.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Username Validate Query Failed. Error: ' . $e->getMessage());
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
        $query = 'SELECT password FROM approver WHERE username = :username;';
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $hashed_password = (string) $stmt->fetchColumn();

        if (!password_verify($password, $hashed_password)) {
            return 'Incorrect Password.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Password Validate Query Failed. Error: ' . $e->getMessage());
    }
}