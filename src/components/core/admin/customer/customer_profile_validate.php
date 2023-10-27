<?php

declare(strict_types=1);

/**
 * Validate all customer profile inputs.
 *
 * @param object $pdo The database connection.
 * @param string $first_name The first name input.
 * @param string $last_name The last name input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * @param string $adress The address input.
 * @param string $password The password input.
 * 
 * @return string An error messages for each input.
 */
function customerValidator(
    object $pdo,
    string $first_name,
    string $last_name,
    string $email, 
    string $phone, 
    string $address, 
    string $old_password,
    string $new_password,
    int $customer_id
): string {
    if ($error = validateInputs($first_name, $last_name, $email, $phone, $address, $old_password)) {
        return $error;
    } elseif ($error = validateFullname($first_name, $last_name)) {
        return $error;
    } elseif ($error = validateEmail($email)) {
        return $error;
    } elseif ($error = validatePhone($phone)) {
        return $error;
    } elseif ($error = validateAddress($address)) {
        return $error;
    } elseif ($error = validatePassword($old_password)) {
        return $error;
    } elseif($error = validateConfirmPassword($pdo, $customer_id, $old_password, $new_password)) {
        return $error;
    }
    return '';
}

/**
 * Validate input fields.
 * 
 * @param string $first_name The first name input.
 * @param string $last_name The last name input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * @param string $address The address input.
 * @param string $password The password input.
 *
 * @return string An error message if there is an empty inputs, else return an empty string.
 */
function validateInputs(
    string $first_name,
    string $last_name,
    string $email,
    string $phone,
    string $address,
    string $old_password
): string {
    if (
        empty($first_name) || 
        empty($last_name) || 
        empty($email) || 
        empty($phone) || 
        empty($address) || 
        empty($old_password)
    ) {
        return 'Fill all input fields!';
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
function validateFullname(string $first_name,string $last_name): string {
    if (strlen($first_name) < 2) {
        return 'First name is too short!';
    } elseif (strlen($first_name) > 50) {
        return 'First name is too long!';
    } elseif (!preg_match('@^[a-zA-Z\s]+$@i', $first_name)) {
        return 'Please enter a valid first name!';
    } elseif (strlen($last_name) < 2) {
        return 'Last name is too short!';
    } elseif (strlen($last_name) > 50) {
        return 'Last name is too long!';
    } elseif (!preg_match('@^[a-zA-Z\s]+$@i', $last_name)) {
        return 'Please enter a valid last name!';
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
function validateEmail(string $email): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email!';
    }
    return '';
}

/**
 * Validate the phone input.
 *
 * @param object $pdo The database connection.
 * @param string $phone The phone input.
 * 
 * @return string An error message if the input is invalid, else return empty string.
 */
function validatePhone(string $phone): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits!';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits!';
    }
    return '';
}

/**
 * Validate the address input.
 *
 * @param string $address The address input.
 * 
 * @return string An error message if the adresss is invalid, else return empty string.
 */
function validateAddress(string $address): string {
    // Validate the address format.
    if (!preg_match('/^[a-zA-Z0-9\s\,\-\.]+$/', $address)) {
        return 'Address is invalid!';
    }
    return '';
}

/**
 * Validate the password input.
 * 
 * @param string $password The password input.
 *
 * @return string An error message if the input is invalid, else return empty string.
 */
function validatePassword(string $password): string {
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters long!';
    } elseif (strlen($password) > 255) {
        return 'Password is too long!';
    } elseif (!preg_match('@[A-Z]@', $password)) {
        return 'Password must contain an uppercase letter!';
    } elseif (!preg_match('@[a-z]@', $password)) {
        return 'Password must contain a lowercase letter!';
    } elseif (!preg_match('@[^\w]@', $password)) {
        return 'Password must contain a symbol!';
    } elseif (!preg_match('@[0-9]@', $password)) {
        return 'Password must contain a number!';
    }
    return '';
}

/**
 * Check if the provided password matches the hashed password in the database.
 *
 * @param object $pdo The database connection.
 * @param string $old_password The hidden old password input.
 * 
 * @return string An error message if the password doesn't match, else return an empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateConfirmPassword(object $pdo, int $customer_id, string $old_password): string {
    try {
        $fetch_query = 'SELECT password FROM customers WHERE customer_id = :customer_id;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->bindValue(':customer_id',  $customer_id, PDO::PARAM_INT);
        $stmt->execute();
        $hashed_password = $stmt->fetchColumn();

        if (!password_verify($old_password, $hashed_password)) {
            return 'Your password is incorrect!';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Password validate query failed. Error: ' . $e->getMessage());
    }
}