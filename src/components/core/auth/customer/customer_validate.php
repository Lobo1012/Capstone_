<?php

declare(strict_types=1);

/**
 * Validate all customer register inputs.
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
function customerRegisterValidator(
    object $pdo,
    string $first_name,
    string $last_name,
    string $email, 
    string $phone, 
    string $address, 
    string $password
): string {
    if ($inputs_error = validateregisterInputs($first_name, $last_name, $email, $phone, $address, $password)) {
        return $inputs_error;
    } elseif ($fullname_error = validateregisterFullname($first_name, $last_name)) {
        return $fullname_error;
    } elseif ($email_error = validateregisterEmail($pdo, $email)) {
        return $email_error;
    } elseif ($phone_error = validateregisterPhone($pdo, $phone)) {
        return $phone_error;
    } elseif ($address_error = validateRegisterAddress($address)) {
        return $address_error;
    } elseif ($password_error = validateregisterPassword($password)) {
        return $password_error;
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
function validateRegisterInputs(
    string $first_name,
    string $last_name,
    string $email,
    string $phone,
    string $address,
    string $password
): string {
    if (
        empty($first_name) || 
        empty($last_name) || 
        empty($email) || 
        empty($phone) || 
        empty($address) || 
        empty($password)
    ) {
        return 'All fields are required.';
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
function validateRegisterFullname(string $first_name,string $last_name): string {
    if (strlen($first_name) < 2) {
        return 'First name is too short.';
    } elseif (strlen($first_name) > 50) {
        return 'First name is too long.';
    } elseif (!preg_match('@^[a-zA-Z\s]+$@i', $first_name)) {
        return 'Please enter a valid first name.';
    } elseif (strlen($last_name) < 2) {
        return 'Last name is too short.';
    } elseif (strlen($last_name) > 50) {
        return 'Last name is too long.';
    } elseif (!preg_match('@^[a-zA-Z\s]+$@i', $last_name)) {
        return 'Please enter a valid last name.';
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
            $fetch_query = 'SELECT * FROM customers WHERE email = :email;';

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
            $fetch_query = 'SELECT * FROM customers WHERE phone = :phone;';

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
 * Validate the address input.
 *
 * @param string $address The address input.
 * 
 * @return string An error message if the adresss is invalid, else return empty string.
 */
function validateRegisterAddress(string $address): string {
    // Validate the address format.
    if (!preg_match('/^[a-zA-Z0-9\s\,\-]+$/', $address)) {
        return 'Address is invalid.';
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
 * Validate all customer login inputs.
 *
 * @param object $pdo The database connection.
 * @param string $email The email input.
 * @param string $password The password input.
 * 
 * @return array An array of error messages for each input.
 */
function customerLoginValidator(object $pdo, string $email, string $password): string {
    if ($input_error = validateloginInputs($email, $password)) {
        return $input_error;
    } elseif ($email_error = validateloginEmail($pdo, $email)) {
        return $email_error;
    } elseif ($password_error = validateloginPassword($pdo, $email, $password)) {
        return $password_error;
    } elseif ($isVerified_error = customerIsVerified($pdo, $email)) {
        return $isVerified_error;
    }
    return '';
}

/**
 * Validate input fields.
 * 
 * @param string $email The email input.
 * @param string $password The password input.
 *
 * @return string An error message if there is an empty inputs, else return an empty string.
 */
function validateLoginInputs(string $email, string $password): string {
    if (empty($email) || empty($password)) {
        return 'All fields are required.';
    }
    return '';
}

/**
 * Validate the email address if it is not registered in the database.
 *
 * @param object $pdo The database connection.
 * @param string $email The email input.
 * 
 * @return string An error message if the email is not registered, else return an empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateLoginEmail(object $pdo, string $email): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM customers WHERE email = :email;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() === 0) {
                return 'Email is not found.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Email validate query failed. Error: ' . $e->getMessage());
        }
    }
}

/**
 * Check if the provided password matches the hashed password in the database.
 *
 * @param object $pdo The database connection.
 * @param string $email The email input.
 * @param string $password The password input.
 * 
 * @return string An error message if the password doesn't match, else return an empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateLoginPassword(object $pdo, string $email, string $password): string {
    try {
        $fetch_query = 'SELECT password FROM customers WHERE email = :email;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $hashed_password = (string)$stmt->fetchColumn();

        if (!password_verify($password, $hashed_password)) {
            return 'Incorrect password.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Password validate query failed. Error: ' . $e->getMessage());
    }
}

function customerIsVerified(object $pdo, string $email): string
{
    try {
        // Get the customer's is_verified status from the database.
        $sql = 'SELECT is_verified FROM customers WHERE email = :email';
        $query = $pdo->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();

        // Check if the customer is verified.
        $isVerified = $query->fetchColumn();
        if ($isVerified === 0) {
        return 'Your email is not verified.';
        } else {
        return '';
        }
    } catch (Exception $e) {
        throw new Exception('Customer is verified query failed. Error: ' . $e->getMessage());
    }
}


// Validate OTP
function customerOTPValidator(PDO $pdo, int $entered_otp): string
{
    // Prepare the SQL statement.
    $sql = 'SELECT * FROM customers WHERE otp = :otp';

    // Bind the OTP to the SQL statement.
    $pdoStatement = $pdo->prepare($sql);
    $pdoStatement->bindParam(':otp', $entered_otp);

    // Execute the SQL statement.
    $pdoStatement->execute();

    // Check if the OTP is valid.
    if ($pdoStatement->rowCount() === 0) {
        // The OTP is not valid.
        return 'OTP is not valid.';
    }
    // The OTP is valid.
    return '';
}

